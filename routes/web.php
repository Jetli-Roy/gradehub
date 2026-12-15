<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassSectionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeFormulaController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\GradeEncodingController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ClassWorkspaceController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\StudentGradeController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PreventBackHistory also stops browsers from restoring private pages after logout.
Route::middleware(['auth', \App\Http\Middleware\PreventBackHistory::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/accounts/{id}/status', [AccountController::class, 'toggleStatus'])->name('accounts.status');
    Route::patch('/accounts/{id}/password', [AccountController::class, 'resetPassword'])->name('accounts.password');
    Route::resource('roles', RoleController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('students', StudentController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('classes', ClassSectionController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/grade-formula', [GradeFormulaController::class, 'index'])->name('formula.index');
    Route::put('/grade-formula/{id}', [GradeFormulaController::class, 'update'])->name('formula.update');
    Route::resource('terms', TermController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('programs', ProgramController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/grade-encoding', [GradeEncodingController::class, 'index'])->name('encode.index');
    Route::put('/grade-encoding/{id}', [GradeEncodingController::class, 'update'])->name('encode.update');
    Route::get('/distribute-students', [EnrollmentController::class, 'index'])->name('distribute.index');
    Route::post('/distribute-students', [EnrollmentController::class, 'store'])->name('distribute.store');
    Route::get('/class-workspace', [ClassWorkspaceController::class, 'index'])->name('classmgmt.index');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/my-grades', [StudentGradeController::class, 'index'])->name('grades.index');
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announce.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announce.store');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
});
