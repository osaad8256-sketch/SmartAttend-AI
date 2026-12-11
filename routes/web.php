<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\FaceEnrollmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SettingController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // لوحة التحكم
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // إدارة الطلاب (مع حذف صورة)
    Route::resource('students', StudentController::class);
    Route::delete('/face-image/{student}/{image}', [StudentController::class, 'deleteFaceImage'])->name('face.image.delete');

    // إدارة المواد
    Route::resource('courses', CourseController::class);

    // إدارة المحاضرات
    Route::resource('lectures', LectureController::class);

    // الحضور المباشر بالـ AI
    Route::get('/lectures/{lecture}/live', [AttendanceController::class, 'live'])->name('lectures.live');
    Route::post('/lectures/{lecture}/recognize', [AttendanceController::class, 'recognize'])->name('lectures.recognize');

    // تسجيل الوجوه (Face Enrollment)
    Route::get('/face-enrollment', [FaceEnrollmentController::class, 'index'])->name('face.index');
    Route::post('/face-enrollment/{student}', [FaceEnrollmentController::class, 'enroll'])->name('face.enroll');
    Route::post('/face-upload/{student}', [FaceEnrollmentController::class, 'upload'])->name('face.upload');
    Route::post('/face-train', [FaceEnrollmentController::class, 'train'])->name('face.train');

    // التقارير
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/{lecture}', [ReportController::class, 'export'])->name('reports.export');

    // الأمان
    Route::get('/security', [SecurityController::class, 'index'])->name('security.index');

    // الإعدادات
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

    // بروفايل المستخدم
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
