<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GoogleAuthController;

// Include debug routes
require __DIR__ . '/debug.php';
require __DIR__ . '/test-assignment.php';

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\GradeController;

Route::get('/', [DashboardController::class, 'welcome']);

// Simple Test Mail Route (temporary for debugging)
Route::get('/simple-test-mail', function () {
    try {
        $to = 'abu15-4716@diu.edu.bd';

        // Test basic mail send without custom classes
        \Illuminate\Support\Facades\Mail::raw('Test email from Laravel Course Management System', function ($message) use ($to) {
            $message->to($to)
                ->subject('Test Email')
                ->from('0xzahed1@gmail.com', 'Test Sender');
        });

        return 'Simple test mail sent successfully to ' . $to;
    } catch (\Exception $e) {
        return 'Simple mail send failed: ' . $e->getMessage();
    }
});

// Test Mail Route (temporary for debugging)
Route::get('/test-mail', function () {
    try {
        $email = 'abu15-4716@diu.edu.bd';
        $verification = \App\Models\EmailVerification::generateToken($email);
        $verificationUrl = route('email.verify.link', ['token' => $verification->token]);

        \Illuminate\Support\Facades\Log::info('Testing verification mail send to: ' . $email);
        \Illuminate\Support\Facades\Log::info('Mail config: ' . json_encode([
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username'),
            'from' => config('mail.from.address')
        ]));

        \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\EmailVerificationLink($email, $verificationUrl));

        return 'Verification mail sent successfully to ' . $email . '<br>Link: <a href="' . $verificationUrl . '">' . $verificationUrl . '</a>';
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Test mail error: ' . $e->getMessage());
        \Illuminate\Support\Facades\Log::error('Test mail trace: ' . $e->getTraceAsString());
        return 'Mail send failed: ' . $e->getMessage() . '<br>Check logs for details.';
    }
});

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

// Google OAuth Routes
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login')->middleware('guest');
Route::get('/auth/google/register', [AuthController::class, 'redirectToGoogleForRegistration'])->name('google.register')->middleware('guest');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback')->middleware('guest');

// GitHub OAuth Routes
Route::get('/auth/github', [AuthController::class, 'redirectToGitHub'])->name('github.login')->middleware('guest');
Route::get('/auth/github/register', [AuthController::class, 'redirectToGitHubForRegistration'])->name('github.register')->middleware('guest');
Route::get('/github/callback', [AuthController::class, 'handleGitHubCallback'])->name('github.callback')->middleware('guest');

// GitHub Account Selection Helper Routes
Route::get('/github/logout-and-login', function () {
    session(['github_oauth_type' => 'login']);
    return redirect('https://github.com/logout');
})->name('github.logout.login')->middleware('guest');

Route::get('/github/logout-and-register', function () {
    session(['github_oauth_type' => 'registration']);
    return redirect('https://github.com/logout');
})->name('github.logout.register')->middleware('guest');

// Email verification routes
Route::get('/email/verify', [AuthController::class, 'showVerificationForm'])->name('email.verify.form');
Route::post('/email/verify', [AuthController::class, 'verifyEmail'])->name('email.verify.submit');
Route::post('/email/resend', [AuthController::class, 'resendOTP'])->name('email.verify.resend');
Route::get('/email/verify-link/{token}', [AuthController::class, 'verifyEmailLink'])->name('email.verify.link');

// Email management routes
Route::post('/email/send-verification', [App\Http\Controllers\EmailController::class, 'sendVerificationEmail'])->name('email.send.verification');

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
    Route::put('/profile/student-id', [ProfileController::class, 'updateStudentId'])->name('profile.student-id.update');

    // Course routes
    Route::get('/courses/manage', [CourseController::class, 'index'])->name('courses.manage');
    Route::resource('courses', CourseController::class);
    Route::get('/courses/{course}/materials', [MaterialController::class, 'index'])->name('courses.materials.index');
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])->name('courses.materials.store');
    Route::get('/courses/{course}/materials/{material}', [MaterialController::class, 'show'])->name('courses.materials.show');
    Route::put('/courses/{course}/materials/{material}', [MaterialController::class, 'update'])->name('courses.materials.update');
    Route::patch('/courses/{course}/materials/{material}/privacy', [MaterialController::class, 'updatePrivacy'])->name('courses.materials.privacy');
    Route::delete('/courses/{course}/materials/{material}', [MaterialController::class, 'destroy'])->name('courses.materials.destroy');

    // Material download routes
    Route::get('/materials/{material}/download/local', [MaterialController::class, 'downloadFromLocal'])->name('materials.download.local');
    Route::get('/materials/{material}/download/google', [MaterialController::class, 'downloadFromGoogleDrive'])->name('materials.download.google');

    // Course enrollment routes
    Route::get('/my-courses', [CourseController::class, 'enrollment'])->name('courses.enrollment');
    Route::get('/student/my-courses', [CourseController::class, 'myCourses'])->name('student.my-courses');
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enrollInCourse'])->name('courses.enroll');
    Route::post('/courses/drop', [CourseController::class, 'drop'])->name('courses.drop');

    // Assignment routes
    Route::resource('assignments', AssignmentController::class);
    Route::get('/assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/assignments/{assignment}/process-submission', [AssignmentController::class, 'processSubmission'])->name('assignments.process-submission');
    Route::get('/assignment-submissions/{submission}/download', [AssignmentController::class, 'downloadSubmission'])->name('assignments.download');

    // Exam routes
    Route::resource('exams', ExamController::class);
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exams/{exam}/attempts', [ExamController::class, 'attempts'])->name('exams.attempts');
    Route::get('/exams/{exam}/result', [ExamController::class, 'result'])->name('exams.result');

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
    Route::get('/student/gradebook', [GradeController::class, 'studentGradebook'])->name('student.gradebook');
});

// Google Drive OAuth routes (for admin setup only)
Route::get('/google/auth', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.auth');
Route::get('/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');
