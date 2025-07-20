<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\GradeController;

Route::get('/', [DashboardController::class, 'welcome']);

// Authentication Routes - Guest Middleware দিয়ে logged in user দের access prevent করা
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->name('password.email')->middleware('guest');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('guest');

// Email verification routes
Route::get('/email/verify', [AuthController::class, 'showVerificationForm'])->name('email.verify.form');
Route::post('/email/verify', [AuthController::class, 'verifyEmail'])->name('email.verify.submit');
Route::post('/email/resend', [AuthController::class, 'resendOTP'])->name('email.verify.resend');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/password/update', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
    Route::post('/profile/preferences/update', [ProfileController::class, 'updatePreferences'])->name('profile.preferences.update');
    Route::post('/profile/course-settings', [ProfileController::class, 'updateCourseSettings'])->name('profile.course-settings');
    Route::post('/profile/course-settings/update', [ProfileController::class, 'updateCourseSettings'])->name('profile.course-settings.update');

    // Course routes
    Route::resource('courses', CourseController::class);
    Route::get('/courses/{course}/materials', [MaterialController::class, 'index'])->name('courses.materials.index');
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])->name('courses.materials.store');
    Route::delete('/courses/{course}/materials/{material}', [MaterialController::class, 'destroy'])->name('courses.materials.destroy');

    // Material download routes
    Route::get('/materials/{material}/download/local', [MaterialController::class, 'downloadFromLocal'])->name('materials.download.local');
    Route::get('/materials/{material}/download/google', [MaterialController::class, 'downloadFromGoogleDrive'])->name('materials.download.google');

    // Course enrollment routes
    Route::get('/my-courses', [CourseController::class, 'enrollment'])->name('courses.enrollment');
    Route::post('/courses/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/drop', [CourseController::class, 'drop'])->name('courses.drop');

    // Assignment routes
    Route::resource('assignments', AssignmentController::class);
    Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');

    // Exam routes
    Route::resource('exams', ExamController::class);
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submit'])->name('exams.submit');

    // Student management routes (for instructors)
    Route::resource('students', StudentController::class);

    // Announcements
    Route::resource('announcements', AnnouncementController::class);

    // Analytics routes (for instructors)
    Route::middleware('instructor')->group(function () {
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
    });

    // Help and Support routes
    Route::get('/help', [HelpController::class, 'index'])->name('help');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // Course details route
    Route::get('/courses/{course}/details', [CourseController::class, 'details'])->name('course.details');

    // Google Drive integration routes
    Route::get('/google/authorize', [CourseController::class, 'googleAuthorize'])->name('google.authorize');

    // Gradebook routes
    Route::get('/gradebook', [GradeController::class, 'index'])->name('gradebook.index');
    Route::post('/gradebook/update', [GradeController::class, 'updateGrade'])->name('gradebook.update');
});

// Instructor routes
Route::middleware(['auth', 'instructor'])->group(function () {
    Route::get('/instructor/dashboard', [DashboardController::class, 'instructorDashboard'])->name('instructor.dashboard');
});

// Student routes
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard', [DashboardController::class, 'studentDashboard'])->name('student.dashboard');
});
