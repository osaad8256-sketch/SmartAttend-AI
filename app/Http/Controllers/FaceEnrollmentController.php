<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\FaceProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FaceEnrollmentController extends Controller
{
    public function index()
    {
        $students = Student::with('user', 'faceProfile')->get();
        return view('face.index', compact('students'));
    }

    // 1. الرفع من الكاميرا
    public function enroll(Request $request, Student $student)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        try {
            $file = $request->file('image');

            $response = Http::attach(
                'file', file_get_contents($file), 'face.jpg'
            )->post(config('services.ai_engine.url') . '/enroll?student_id=' . $student->id);

            if ($response->failed()) {
                return response()->json(['error' => 'فشل الاتصال بمحرك الذكاء الاصطناعي'], 500);
            }

            $data = $response->json();

            if ($data['status'] === 'success') {
                $this->updateFaceProfile($student->id);
                return response()->json(['success' => 'تم تسجيل الوجه بنجاح!', 'data' => $data]);
            }

            return response()->json(['error' => $data['detail'] ?? 'حدث خطأ غير متوقع'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => 'خطأ في الاتصال: ' . $e->getMessage()], 500);
        }
    }

    // 2. الرفع من الملفات (الجديد)
    public function upload(Request $request, Student $student)
    {
        $request->validate([
            'image_file' => 'required|image|max:5120',
        ]);

        try {
            $file = $request->file('image_file');

            $response = Http::attach(
                'file', file_get_contents($file), 'face.jpg'
            )->post(config('services.ai_engine.url') . '/enroll?student_id=' . $student->id);

            if ($response->failed()) {
                return back()->with('error', 'فشل الاتصال بمحرك الذكاء الاصطناعي');
            }

            $data = $response->json();

            if ($data['status'] === 'success') {
                $this->updateFaceProfile($student->id);
                return back()->with('success', 'تم رفع صورة الوجه بنجاح!');
            }

            return back()->with('error', $data['detail'] ?? 'حدث خطأ غير متوقع');

        } catch (\Exception $e) {
            return back()->with('error', 'خطأ في الاتصال: ' . $e->getMessage());
        }
    }

    // دالة مساعدة لتحديث عدد الصور
    private function updateFaceProfile($studentId)
    {
        FaceProfile::updateOrCreate(
            ['student_id' => $studentId],
            [
                'status' => 'pending',
                'samples_count' => DB::raw('samples_count + 1'),
                'enrolled_at' => now(),
            ]
        );
    }

    // 3. تدريب النموذج
    public function train()
    {
        try {
            $response = Http::post(config('services.ai_engine.url') . '/train');
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطأ في الاتصال: ' . $e->getMessage()], 500);
        }
    }
}
