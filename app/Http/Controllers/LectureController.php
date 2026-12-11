<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LectureController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $lectures = Lecture::with('course')->latest()->paginate(10);
        } else {
            $lectures = Lecture::whereHas('course', function($query) {
                $query->where('doctor_id', Auth::id());
            })->with('course')->latest()->paginate(10);
        }

        return view('lectures.index', compact('lectures'));
    }

    public function create()
    {
        $courses = Course::where('doctor_id', Auth::id())->get();
        if ($courses->isEmpty()) {
            return redirect()->route('courses.create')->with('error', 'لازم تضيف مادة دراسية الأول.');
        }
        return view('lectures.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lecture_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        Lecture::create([
            'course_id' => $request->course_id,
            'lecture_date' => $request->lecture_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'scheduled',
        ]);

        return redirect()->route('lectures.index')->with('success', 'تمت إضافة المحاضرة بنجاح');
    }

    public function show(Lecture $lecture)
    {
        if (Auth::user()->role !== 'admin' && $lecture->course->doctor_id !== Auth::id()) {
            abort(403);
        }
        return view('lectures.show', compact('lecture'));
    }

    public function destroy(Lecture $lecture)
    {
        try {
            $lecture->delete();
            return redirect()->route('lectures.index')->with('success', 'تم حذف المحاضرة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }
}
