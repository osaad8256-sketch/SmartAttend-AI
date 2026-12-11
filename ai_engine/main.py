from fastapi import FastAPI, UploadFile, File, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from fastapi.staticfiles import StaticFiles
import cv2
import numpy as np
import os
from config import DATASET_DIR, MODELS_DIR, MODEL_PATH, CASCADE_PATH, THRESHOLD

app = FastAPI(title="SmartAttend AI Engine", version="1.0")

# السماح لـ Laravel بالاتصال بالسيرفر
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# إتاحة فولدر dataset للعرض عبر المتصفح
os.makedirs(DATASET_DIR, exist_ok=True)
app.mount("/dataset", StaticFiles(directory=DATASET_DIR), name="dataset")

# تحميل الـ Haar Cascade
face_cascade = cv2.CascadeClassifier(CASCADE_PATH)

# تحميل النموذج لو موجود
recognizer = cv2.face.LBPHFaceRecognizer_create()
model_trained = False

if os.path.exists(MODEL_PATH):
    recognizer.read(MODEL_PATH)
    model_trained = True

os.makedirs(MODELS_DIR, exist_ok=True)

@app.get("/health")
def health_check():
    return {"status": "ok", "model_trained": model_trained}

@app.post("/enroll")
async def enroll_face(student_id: int, file: UploadFile = File(...)):
    contents = await file.read()
    nparr = np.frombuffer(contents, np.uint8)
    img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)

    if img is None:
        raise HTTPException(status_code=400, detail="الصورة غير صالحة")

    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    faces = face_cascade.detectMultiScale(gray, 1.1, 4)
    if len(faces) == 0:
        raise HTTPException(status_code=400, detail="لم يتم اكتشاف وجه في الصورة")

    student_dir = os.path.join(DATASET_DIR, str(student_id))
    os.makedirs(student_dir, exist_ok=True)

    (x, y, w, h) = faces[0]
    face_img = gray[y:y+h, x:x+w]
    file_path = os.path.join(student_dir, f"{len(os.listdir(student_dir)) + 1}.jpg")
    cv2.imwrite(file_path, face_img)

    return {"status": "success", "message": "تم حفظ صورة الوجه", "student_id": student_id}

@app.post("/train")
def train_model():
    global model_trained
    if not os.path.exists(DATASET_DIR) or not os.listdir(DATASET_DIR):
        raise HTTPException(status_code=400, detail="لا توجد صور مسجلة للتدريب")

    faces = []
    ids = []

    for student_id in os.listdir(DATASET_DIR):
        student_dir = os.path.join(DATASET_DIR, student_id)
        if os.path.isdir(student_dir):
            for img_name in os.listdir(student_dir):
                img_path = os.path.join(student_dir, img_name)
                img = cv2.imread(img_path, cv2.IMREAD_GRAYSCALE)
                if img is not None:
                    faces.append(img)
                    ids.append(int(student_id))

    if len(faces) == 0:
        raise HTTPException(status_code=400, detail="الصور غير صالحة")

    recognizer.train(faces, np.array(ids))
    recognizer.save(MODEL_PATH)
    model_trained = True

    return {"status": "success", "message": f"تم تدريب النموذج على {len(faces)} صورة"}

@app.post("/recognize")
async def recognize_face(file: UploadFile = File(...)):
    if not model_trained:
        raise HTTPException(status_code=400, detail="النموذج غير مدرب بعد")

    contents = await file.read()
    nparr = np.frombuffer(contents, np.uint8)
    img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)

    if img is None:
        return {"status": "unknown", "message": "الصورة غير صالحة"}

    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    faces = face_cascade.detectMultiScale(gray, 1.1, 4)
    if len(faces) == 0:
        return {"status": "unknown", "message": "لم يتم اكتشاف وجه"}

    results = []
    for (x, y, w, h) in faces:
        face_img = gray[y:y+h, x:x+w]
        student_id, distance = recognizer.predict(face_img)

        if distance < THRESHOLD:
            results.append({"status": "recognized", "student_id": int(student_id), "distance": round(distance, 2)})
        else:
            results.append({"status": "unknown", "distance": round(distance, 2)})

    return {"status": "success", "faces": results}
