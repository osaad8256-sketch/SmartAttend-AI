<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AttendanceController extends Controller
{
    // عرض صفحة الكاميرا
    public function live(Lecture $lecture)
    {
        if (Auth::user()->role !== 'admin' && $lecture->course->doctor_id !== Auth::id()) {
            abort(403);
        }

        // فتح المحاضرة
        $lecture->update(['status' => 'active']);

        return view('lectures.live', compact('lecture'));
    }

    // استقبال الصورة من المتصفح وارسالها للـ AI
    public function recognize(Request $request, Lecture $lecture)
    {
        $request->validate(['image' => 'required|image']);

        // التأكد إن المحاضرة لسه نشطة
        if ($lecture->status !== 'active') {
            return response()->json(['error' => 'المحاضرة غير نشطة حالياً'], 400);
        }

        try {
            $file = $request->file('image');

            // إرسال الصورة إلى سيرفر Python
            $response = Http::attach(
                'file', file_get_contents($file), 'frame.jpg'
            )->post(config('services.ai_engine.url') . '/recognize');

            if ($response->failed()) {
                return response()->json(['error' => 'فشل الاتصال بالذكاء الاصطناعي'], 500);
            }

            $data = $response->json();

            // لو مفيش وجوه
            if ($data['status'] !== 'success' || empty($data['faces'])) {
                return response()->json(['status' => 'unknown']);
            }

            $face = $data['faces'][0]; // بناخد أول وش

            if ($face['status'] === 'recognized') {
                $student = Student::with('user')->find($face['student_id']);

                if (!$student) {
                    return response()->json(['status' => 'unknown']);
                }

                // التأكد إنه مش متسجل قبل كده في المحاضرة دي
                $alreadyAttended = Attendance::where('student_id', $student->id)
                                             ->where('lecture_id', $lecture->id)
                                             ->exists();

                if ($alreadyAttended) {
                    return response()->json([
                        'status' => 'already_attended',
                        'student_name' => $student->user->name
                    ]);
                }

                // تسجيل الحضور في الداتابيز
                Attendance::create([
                    'student_id' => $student->id,
                    'lecture_id' => $lecture->id,
                    'check_in' => now(),
                    'status' => 'present',
                    'confidence' => $face['distance'],
                ]);

                return response()->json([
                    'status' => 'attended',
                    'student_name' => $student->user->name,
                    'university_id' => $student->university_id,
                    'distance' => $face['distance'],
                ]);
            }

            return response()->json(['status' => 'unknown']);

        } catch (\Exception $e) {
            return response()->json(['error' => 'خطأ: ' . $e->getMessage()], 500);
        }
    }
}
