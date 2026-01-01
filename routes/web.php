<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
// Master Data
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudyPeriodController;
use App\Http\Controllers\ScheduleController;
// Users
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\ProfileController;
// Features
use App\Http\Controllers\ClassPicketController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\GateScannerController;
use App\Http\Controllers\GateAttendanceController;
use App\Http\Controllers\GateReportController;
use App\Http\Controllers\AttendanceRuleController;
use App\Http\Controllers\StudentPermissionController;
// Monitoring Guru
use App\Http\Controllers\AdminTeacherAttendanceController;
use App\Http\Controllers\AdminJournalReportController;
use App\Http\Controllers\TeacherReportController;
use App\Http\Controllers\AdminTeachingRecapController;
// Guru Area
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\TeachingJournalController;
use App\Http\Controllers\TeacherPermissionController;
// Kalender
use App\Http\Controllers\CalendarController;
// Naik Kelas
use App\Http\Controllers\ClassPromotionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. GUEST
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// 2. AUTHENTICATED (Semua User Login)
Route::middleware(['auth'])->group(function () {
    
    Route::post('/logout', function () {
        Illuminate\Support\Facades\Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PROFIL SAYA (Self Service)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // API INTERNAL (AJAX Jadwal) - Akses Global Auth
    Route::get('/api/teachers/{id}/subjects', [ScheduleController::class, 'getTeacherSubjects']);
    Route::post('/api/schedules/check-availability', [ScheduleController::class, 'checkAvailability']);

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');


    // ====================================================
    // ZONE ADMIN (Prefix: /admin, Name: admin.)
    // ====================================================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // A. DATA MASTER
        Route::resource('academic-years', AcademicYearController::class);
        Route::patch('/academic-years/{id}/activate', [AcademicYearController::class, 'activate'])->name('academic-years.activate');
        
        Route::resource('subjects', SubjectController::class);
        Route::resource('study-periods', StudyPeriodController::class);
        Route::resource('schedules', ScheduleController::class);

        // B. MANAJEMEN USER
        Route::resource('teachers', TeacherController::class);
        // ROUTE LAMPIRAN GURU (BARU)
        Route::post('/teachers/{id}/attachment', [TeacherController::class, 'storeAttachment'])->name('teachers.attachment.store');
        Route::delete('/teachers/attachments/{id}', [TeacherController::class, 'destroyAttachment'])->name('teachers.attachment.destroy');

        Route::resource('students', StudentController::class)->except(['index', 'show']);
        Route::resource('administrators', AdministratorController::class);
        
        // Fitur Siswa Spesifik
        Route::patch('/students/{id}/generate-qr', [StudentController::class, 'generateQr'])->name('students.generate-qr');
        Route::post('/students/{id}/attachment', [StudentController::class, 'storeAttachment'])->name('students.attachment.store');
        Route::delete('/attachments/{id}', [StudentController::class, 'destroyAttachment'])->name('students.attachment.destroy');

        // C. PENGATURAN
        Route::get('/school-profile', [SchoolProfileController::class, 'index'])->name('school-profile.index');
        Route::put('/school-profile', [SchoolProfileController::class, 'update'])->name('school-profile.update');
        
        Route::resource('attendance-rules', AttendanceRuleController::class)->only(['index', 'edit', 'update']);
        
        // D. ABSENSI GERBANG (QR)
        Route::delete('/gate/{id}', [GateAttendanceController::class, 'destroy'])->name('gate.destroy');
        Route::get('/gate/report', [GateReportController::class, 'index'])->name('gate.report');
        Route::get('/gate/report/pdf', [GateReportController::class, 'printPdf'])->name('gate.report.pdf');

        // E. APPROVAL & MONITORING
        
        // Izin Siswa
        Route::get('/permissions', [StudentPermissionController::class, 'index'])->name('permissions.index');
        Route::patch('/permissions/{id}', [StudentPermissionController::class, 'approve'])->name('permissions.approve');
        Route::get('/permissions/{id}/edit', [StudentPermissionController::class, 'edit'])->name('permissions.edit');
        Route::put('/permissions/{id}', [StudentPermissionController::class, 'update'])->name('permissions.update');
        Route::delete('/permissions/{id}', [StudentPermissionController::class, 'destroy'])->name('permissions.destroy');

        // Izin Guru
        Route::get('/teacher-permissions', [TeacherPermissionController::class, 'adminIndex'])->name('teacher-permissions.index');
        Route::patch('/teacher-permissions/{id}', [TeacherPermissionController::class, 'approve'])->name('teacher-permissions.approve');
        Route::get('/teacher-permissions/{id}/edit', [TeacherPermissionController::class, 'adminEdit'])->name('teacher-permissions.edit');
        Route::put('/teacher-permissions/{id}', [TeacherPermissionController::class, 'adminUpdate'])->name('teacher-permissions.update');
        Route::delete('/teacher-permissions/{id}', [TeacherPermissionController::class, 'adminDestroy'])->name('teacher-permissions.destroy');
        Route::get('/teacher-permissions/pdf', [TeacherPermissionController::class, 'printPdf'])->name('teacher-permissions.pdf');

        // Monitoring Guru (Absen & Jurnal)
        Route::get('/teacher-attendance-log', [AdminTeacherAttendanceController::class, 'index'])->name('teacher-attendance.index');
        Route::get('/teacher-attendance-log/pdf', [AdminTeacherAttendanceController::class, 'printPdf'])->name('teacher-attendance.pdf');
        
        Route::get('/teacher-report', [TeacherReportController::class, 'index'])->name('teacher-report.index');
        Route::get('/teacher-report/pdf', [TeacherReportController::class, 'printPdf'])->name('teacher-report.pdf');
        
        Route::get('/journal-report', [AdminJournalReportController::class, 'index'])->name('journal-report.index');
        Route::get('/journal-report/pdf', [AdminJournalReportController::class, 'printPdf'])->name('journal-report.pdf');
        
        Route::get('/teaching-recap', [AdminTeachingRecapController::class, 'index'])->name('teaching-recap.index');
        Route::get('/teaching-recap/pdf', [AdminTeachingRecapController::class, 'printPdf'])->name('teaching-recap.pdf');
        // KALENDER PENDIDIKAN
        Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');
        Route::delete('/calendar/{id}', [CalendarController::class, 'destroy'])->name('calendar.destroy');
        // Route Import
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
        Route::post('teachers/import', [TeacherController::class, 'import'])->name('teachers.import');
        // ROUTE KENAIKAN KELAS
        Route::get('/promotions', [ClassPromotionController::class, 'index'])->name('promotions.index');
        Route::post('/promotions', [ClassPromotionController::class, 'process'])->name('promotions.process');
    });

    // ====================================================
    // ZONE AKSES BERSAMA (ADMIN & GURU)
    // ====================================================
    Route::middleware(['role:admin|guru'])->prefix('admin')->name('admin.')->group(function () {
        
        // 1. SCANNER & MONITORING
        Route::get('/gate/scanner', [GateScannerController::class, 'index'])->name('gate.scanner');
        Route::post('/gate/scan', [GateScannerController::class, 'process'])->name('gate.process');
        Route::get('/gate/monitoring', [GateAttendanceController::class, 'index'])->name('gate.index');
        Route::get('/gate/monitoring/pdf', [GateAttendanceController::class, 'printPdf'])->name('gate.monitoring.pdf');

        // 2. MANAJEMEN SISWA
        Route::get('/students/print-all', [StudentController::class, 'printAllCards'])->name('students.print-all');
        Route::get('/students/{id}/print-card', [StudentController::class, 'printCard'])->name('students.print-card');
        
        // Route Resource ditaruh di bawahnya
        Route::resource('students', StudentController::class)->only(['index', 'show']);

        // 3. MANAJEMEN KELAS & PIKET
        Route::resource('classrooms', ClassroomController::class);
        Route::post('/class-pickets', [ClassPicketController::class, 'store'])->name('class-pickets.store');
        Route::delete('/class-pickets/{id}', [ClassPicketController::class, 'destroy'])->name('class-pickets.destroy');
    });


    // ====================================================
    // ZONE GURU (Tidak perlu prefix admin)
    // ====================================================
    Route::middleware(['role:guru'])->group(function () {
        Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'create'])->name('teacher-attendance.create');
        Route::post('/teacher-attendance', [TeacherAttendanceController::class, 'store'])->name('teacher-attendance.store');
        
        Route::get('/my-schedule', [TeachingJournalController::class, 'index'])->name('teacher-journal.index');
        Route::get('/my-schedule/{schedule}/journal', [TeachingJournalController::class, 'create'])->name('teacher-journal.create');
        Route::post('/my-schedule/{schedule}/journal', [TeachingJournalController::class, 'store'])->name('teacher-journal.store');
        
        // Izin Guru (Sisi Guru)
        Route::get('/my-permissions', [TeacherPermissionController::class, 'index'])->name('teacher-permissions.my_index');
        Route::get('/my-permissions/create', [TeacherPermissionController::class, 'create'])->name('teacher-permissions.create');
        Route::post('/my-permissions', [TeacherPermissionController::class, 'store'])->name('teacher-permissions.store');
    });


    // ====================================================
    // ZONE SISWA
    // ====================================================
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/permissions/create', [StudentPermissionController::class, 'create'])->name('permissions.create');
        Route::post('/permissions', [StudentPermissionController::class, 'store'])->name('permissions.store');
    });

});