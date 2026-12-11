<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user', 'faceProfile')->latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'university_id' => 'required|string|unique:students,university_id',
            'department' => 'required|string|max:100',
            'level' => 'required|integer|min:1|max:4',
        ]);

        try {
            DB::beginTransaction();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->university_id),
                'role' => 'student',
            ]);
            Student::create([
                'user_id' => $user->id,
                'university_id' => $request->university_id,
                'department' => $request->department,
                'level' => $request->level,
            ]);
            DB::commit();
            return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Student $student)
    {
        $images = [];
        $studentDatasetPath = base_path('ai_engine/dataset/' . $student->id);

        if (is_dir($studentDatasetPath)) {
            $files = scandir($studentDatasetPath);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $images[] = $file;
                }
            }
        }

        // جلب سجل الحضور
        $attendances = $student->attendance()
            ->with('lecture.course')
            ->latest()
            ->paginate(10);

        return view('students.show', compact('student', 'images', 'attendances'));
    }

    public function destroy(Student $student)
    {
        try {
            // 1. حذف مجلد الصور من Python
            $studentDatasetPath = base_path('ai_engine/dataset/' . $student->id);
            if (is_dir($studentDatasetPath)) {
                File::deleteDirectory($studentDatasetPath);
            }

            // 2. حذف المستخدم (هيتمسح معاه الطالب والـ faceProfile)
            if ($student->user) {
                $student->user->delete();
            }

            return redirect()->route('students.index')->with('success', 'تم حذف الطالب وكل صوره بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }

    public function deleteFaceImage(Student $student, $image)
    {
        $imagePath = base_path('ai_engine/dataset/' . $student->id . '/' . $image);

        if (file_exists($imagePath)) {
            unlink($imagePath);
            return back()->with('success', 'تم حذف الصورة بنجاح');
        }

        return back()->with('error', 'الصورة غير موجودة');
    }
}
