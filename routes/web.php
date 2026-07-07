<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\JumuiyaController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContributionController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Member Self-Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::prefix('panel')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/check-session', function () {
            return response()->json(['authenticated' => true]);
        })->name('check.session');

        Route::get('/notifications', function () {
            $user = auth()->user();
            $needsPasswordChange = $user->needsPasswordChange();
            $newEvents = \App\Models\Event::where('is_active', true)
                ->where('created_at', '>=', now()->subDays(7))
                ->where('event_date', '>=', now())
                ->count();
            $pendingMembers = 0;
            if ($user->isMwenyekiti() || $user->isKatibu()) {
                $pendingMembers = \App\Models\User::where('is_active', false)->count();
            }
            $total = $newEvents + $pendingMembers + ($needsPasswordChange ? 1 : 0);

            return response()->json([
                'new_events' => $newEvents,
                'pending_members' => $pendingMembers,
                'needs_password_change' => $needsPasswordChange,
                'total' => $total
            ]);
        })->name('notifications.count');
    });

    // Members Management
    Route::prefix('panel')->group(function () {
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
        Route::post('/members', [MemberController::class, 'store'])->name('members.store');
        Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show');
        Route::get('/members/{id}/contributions', [MemberController::class, 'contributions'])->name('members.contributions');
        Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
        Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');

        // Member Import
        Route::get('/members/import/form', [MemberController::class, 'importForm'])->name('members.import.form');
        Route::post('/members/import', [MemberController::class, 'import'])->name('members.import');
        Route::get('/members/import/template', [MemberController::class, 'downloadTemplate'])->name('members.import.template');

        // Member Activation
        Route::post('/members/{id}/activate', [MemberController::class, 'activate'])->name('members.activate');
        Route::post('/members/{id}/deactivate', [MemberController::class, 'deactivate'])->name('members.deactivate');
        Route::post('/members/bulk-activate', [MemberController::class, 'bulkActivate'])->name('members.bulk-activate');

        // Departments CRUD
        Route::get('/departments', [\App\Http\Controllers\DepartmentController::class, 'index'])->name('departments.index');
        Route::get('/departments/create', [\App\Http\Controllers\DepartmentController::class, 'create'])->name('departments.create');
        Route::post('/departments', [\App\Http\Controllers\DepartmentController::class, 'store'])->name('departments.store');
        Route::get('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'show'])->name('departments.show');
        Route::get('/departments/{id}/edit', [\App\Http\Controllers\DepartmentController::class, 'edit'])->name('departments.edit');
        Route::put('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'destroy'])->name('departments.destroy');

        // Cells/Jumuiya CRUD
        Route::get('/jumuiyas', [JumuiyaController::class, 'index'])->name('jumuiyas.index');
        Route::get('/jumuiyas/create', [JumuiyaController::class, 'create'])->name('jumuiyas.create');
        Route::post('/jumuiyas', [JumuiyaController::class, 'store'])->name('jumuiyas.store');
        Route::get('/jumuiyas/{id}', [JumuiyaController::class, 'show'])->name('jumuiyas.show');
        Route::get('/jumuiyas/{id}/edit', [JumuiyaController::class, 'edit'])->name('jumuiyas.edit');
        Route::put('/jumuiyas/{id}', [JumuiyaController::class, 'update'])->name('jumuiyas.update');
        Route::delete('/jumuiyas/{id}', [JumuiyaController::class, 'destroy'])->name('jumuiyas.destroy');
        Route::post('/jumuiyas/{id}/assign-members', [JumuiyaController::class, 'assignMembers'])->name('jumuiyas.assign-members');
        Route::delete('/jumuiyas/{id}/members/{memberId}', [JumuiyaController::class, 'removeMember'])->name('jumuiyas.remove-member');
    });

    // Attendance Management
    Route::prefix('panel')->group(function () {
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::get('/attendance/check-existing', [AttendanceController::class, 'checkExisting'])->name('attendance.check-existing');
        Route::get('/attendance/today', [AttendanceController::class, 'getTodayAttendance'])->name('attendance.today');
        Route::get('/attendance/meeting-details', [AttendanceController::class, 'getMeetingDetails'])->name('attendance.meeting-details');
        Route::get('/attendance/recent', [AttendanceController::class, 'recent'])->name('attendance.recent');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/attendance/{id}', [AttendanceController::class, 'show'])->name('attendance.show');
        Route::get('/attendance/{id}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/attendance/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    });

    // Contributions (Michango)
    Route::prefix('panel')->group(function () {
        Route::get('/contributions', [ContributionController::class, 'index'])->name('contributions.index');
        Route::get('/contributions/create', [ContributionController::class, 'create'])->name('contributions.create');
        Route::post('/contributions', [ContributionController::class, 'store'])->name('contributions.store');
        Route::get('/contributions/{id}', [ContributionController::class, 'show'])->name('contributions.show');
        Route::get('/contributions/{id}/edit', [ContributionController::class, 'edit'])->name('contributions.edit');
        Route::put('/contributions/{id}', [ContributionController::class, 'update'])->name('contributions.update');
        Route::delete('/contributions/{id}', [ContributionController::class, 'destroy'])->name('contributions.destroy');
    });

    // Elimu (Learning/Study Papers)
    Route::prefix('panel')->group(function () {
        Route::get('/elimu', [\App\Http\Controllers\ElimuController::class, 'index'])->name('elimu.index');
        Route::get('/elimu/create', [\App\Http\Controllers\ElimuController::class, 'create'])->name('elimu.create');
        Route::post('/elimu', [\App\Http\Controllers\ElimuController::class, 'store'])->name('elimu.store');
        Route::get('/elimu/pending', [\App\Http\Controllers\ElimuController::class, 'pending'])->name('elimu.pending');
        Route::get('/elimu/{id}', [\App\Http\Controllers\ElimuController::class, 'show'])->name('elimu.show');
        Route::get('/elimu/{id}/download', [\App\Http\Controllers\ElimuController::class, 'download'])->name('elimu.download');
        Route::get('/elimu/{id}/preview', [\App\Http\Controllers\ElimuController::class, 'preview'])->name('elimu.preview');
        Route::get('/elimu/{id}/edit', [\App\Http\Controllers\ElimuController::class, 'edit'])->name('elimu.edit');
        Route::put('/elimu/{id}', [\App\Http\Controllers\ElimuController::class, 'update'])->name('elimu.update');
        Route::delete('/elimu/{id}', [\App\Http\Controllers\ElimuController::class, 'destroy'])->name('elimu.destroy');
        Route::post('/elimu/{id}/approve', [\App\Http\Controllers\ElimuController::class, 'approve'])->name('elimu.approve');
        Route::post('/elimu/{id}/reject', [\App\Http\Controllers\ElimuController::class, 'reject'])->name('elimu.reject');
        
        // AJAX endpoints
        Route::get('/elimu/stats', [\App\Http\Controllers\ElimuController::class, 'getStats'])->name('elimu.stats');
        Route::get('/elimu/papers', [\App\Http\Controllers\ElimuController::class, 'getPapers'])->name('elimu.papers');
    });

    // Events Management
    Route::prefix('panel')->group(function () {
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
        Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

        Route::get('/events/{id}/attendance', [EventController::class, 'attendance'])->name('events.attendance');
        Route::post('/events/{id}/attendance', [EventController::class, 'storeAttendance'])->name('events.attendance.store');
    });

    // Reports
    Route::prefix('panel')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/members', [ReportController::class, 'members'])->name('reports.members');
        Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/reports/attendance-pdf', [ReportController::class, 'attendancePDF'])->name('reports.attendance-pdf');
        Route::get('/reports/daily-attendance-pdf', [ReportController::class, 'dailyAttendancePDF'])->name('reports.daily-attendance-pdf');
        Route::get('/reports/weekly-attendance-pdf', [ReportController::class, 'weeklyAttendancePDF'])->name('reports.weekly-attendance-pdf');
        Route::get('/reports/contributions', [ReportController::class, 'contributions'])->name('reports.contributions');
        Route::get('/reports/events', [ReportController::class, 'events'])->name('reports.events');
        Route::get('/reports/grand', [ReportController::class, 'grandReport'])->name('reports.grand');
        Route::get('/reports/service/{id}', [ReportController::class, 'serviceReport'])->name('reports.service');
        Route::get('/reports/service/{id}/pdf', [ReportController::class, 'serviceReportPDF'])->name('reports.service.pdf');
        Route::get('/reports/weekly-sheet', [ReportController::class, 'weeklyAttendanceSheet'])->name('reports.weekly-sheet');
        Route::get('/reports/members-pdf', [ReportController::class, 'membersPDF'])->name('reports.members-pdf');
        Route::get('/reports/attendance-report-pdf', [ReportController::class, 'attendanceReportPDF'])->name('reports.attendance-report-pdf');
        Route::get('/reports/contributions-pdf', [ReportController::class, 'contributionsPDF'])->name('reports.contributions-pdf');
        Route::get('/reports/events-pdf', [ReportController::class, 'eventsPDF'])->name('reports.events-pdf');
        Route::get('/reports/download/{filename}', [ReportController::class, 'download'])->name('reports.download');
    });

    // Settings
    Route::prefix('panel')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general.update');
        Route::put('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
        Route::put('/settings/password', [SettingController::class, 'updatePassword'])->name('settings.password.update');
        Route::put('/settings/fellowship', [SettingController::class, 'updateFellowship'])->name('settings.fellowship.update');
    });

});

// API Routes
Route::prefix('api')->middleware(['auth'])->group(function () {
    Route::get('/dashboard-stats', [DashboardController::class, 'getStats'])->name('api.dashboard.stats');
    Route::get('/recent-activities', [DashboardController::class, 'getRecentActivities'])->name('api.dashboard.recent-activities');
    Route::get('/members/search', [MemberController::class, 'search'])->name('api.members.search');
    Route::get('/jumuiyas', [JumuiyaController::class, 'getJumuiyasApi'])->name('api.jumuiyas');
});

// Fallback Route
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
