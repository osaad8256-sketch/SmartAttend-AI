<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Enumerable;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $lectureId;

    public function __construct($lectureId)
    {
        $this->lectureId = $lectureId;
    }

    /**
     * @return \Illuminate\Support\Enumerable
     */
    public function collection(): Enumerable
    {
        return Attendance::with(['student.user', 'lecture.course'])
            ->where('lecture_id', $this->lectureId)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Student Name',
            'University ID',
            'Course',
            'Check In Time',
            'Status',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->student->user->name ?? 'N/A',
            $attendance->student->university_id ?? 'N/A',
            $attendance->lecture->course->name ?? 'N/A',
            $attendance->check_in,
            strtoupper($attendance->status),
        ];
    }
}
