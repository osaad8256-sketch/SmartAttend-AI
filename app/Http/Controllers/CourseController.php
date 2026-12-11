<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $courses = Course::with('doctor')->withCount('lectures')->latest()->paginate(10);
        } else {
            $courses = Course::where('doctor_id', Auth::id())->withCount('lectures')->latest()->paginate(10);
        }
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course_code' => 'required|string|unique:courses,course_code',
        ]);

        Course::create([
            'name' => $request->name,
            'course_code' => $request->course_code,
            'doctor_id' => Auth::id(),
        ]);

        return redirect()->route('courses.index')->with('success', 'تمت إضافة المادة بنجاح');
    }

    public function destroy(Course $course)
    {
        try {
            // مسح المحاضرات المرتبطة بالمادة
            $course->lectures()->delete();
            // مسح المادة
            $course->delete();
            return redirect()->route('courses.index')->with('success', 'تم حذف المادة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }
}
