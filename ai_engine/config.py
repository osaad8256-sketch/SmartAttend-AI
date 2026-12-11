import os
import cv2

# المسارات الأساسية
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_DIR = os.path.join(BASE_DIR, "dataset")
MODELS_DIR = os.path.join(BASE_DIR, "models")
MODEL_PATH = os.path.join(MODELS_DIR, "trainer.yml")

# مسار الـ Haar Cascade
CASCADE_PATH = cv2.data.haarcascades + 'haarcascade_frontalface_default.xml'

# إعدادات التعرف
THRESHOLD = 80.0
