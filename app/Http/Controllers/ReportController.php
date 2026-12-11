<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\Attendance;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $lectures = Lecture::with('course')->withCount('attendance')->latest()->paginate(10);
        return view('reports.index', compact('lectures'));
    }

    public function export($lectureId)
    {
        return Excel::download(new AttendanceExport($lectureId), 'attendance_lecture_' . $lectureId . '.xlsx');
    }
}
