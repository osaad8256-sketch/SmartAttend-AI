<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalLectures = Lecture::count();
        $totalAttendance = Attendance::where('status', 'present')->count();

        // بيانات الرسم البياني (حضور vs غياب)
        $presentCount = Attendance::where('status', 'present')->count();
        $lateCount = Attendance::where('status', 'late')->count();
        $absentCount = Attendance::where('status', 'absent')->count();

        $chartData = [
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
        ];

        // آخر 5 عمليات حضور
        $recentAttendance = Attendance::with(['student.user', 'lecture.course'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalLectures',
            'totalAttendance',
            'recentAttendance',
            'chartData'
        ));
    }
}
