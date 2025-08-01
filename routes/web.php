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
require __DIR__ . '/debug-enrollment.php';
require __DIR__ . '/test-system.php';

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

// Google Refresh Token Generator Route
Route::get('/oauth/refresh-token', function() {
    return view('oauth.refresh-token');
})->name('oauth.refresh-token');

// Test material creation route
Route::post('/test/material/{course}', function($courseId) {
    try {
        $course = App\Models\Course::findOrFail($courseId);
        $user = Illuminate\Support\Facades\Auth::user();
        
        return response()->json([
            'success' => true,
            'message' => 'Test endpoint working',
            'data' => [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_role' => $user->role,
                'can_add' => $user->role === 'instructor' && $course->instructor_id === $user->id,
                'post_data' => request()->all()
            ]
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});

// Debug route
Route::get('/debug/material', function() {
    try {
        $user = Illuminate\Support\Facades\Auth::user();
        $course = App\Models\Course::first();
        
        if (!$user) {
            return response()->json(['error' => 'No user logged in']);
        }
        
        if (!$course) {
            return response()->json(['error' => 'No course found']);
        }
        
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role
            ],
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'instructor_id' => $course->instructor_id
            ],
            'can_add_material' => $user->role === 'instructor' && $course->instructor_id === $user->id
        ]);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

// Simple Google OAuth Token Route  
Route::get('/google/token', function() {
    if (!request('code')) {
        // If no code, redirect to auth
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(url('/google/token'));
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope('https://www.googleapis.com/auth/drive');
        
        return redirect($client->createAuthUrl());
    }
    
    // Process the authorization code
    try {
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(url('/google/token'));
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope('https://www.googleapis.com/auth/drive');
        
        $tokenResponse = $client->fetchAccessTokenWithAuthCode(request('code'));
        
        if (isset($tokenResponse['error'])) {
            return response()->json(['error' => $tokenResponse['error_description']]);
        }
        
        $html = '
        <html>
        <head><title>Google OAuth Success</title></head>
        <body style="font-family: Arial, sans-serif; padding: 50px; background: #f5f5f5;">
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h1 style="color: green;">🎉 Success! OAuth Token Received</h1>';
        
        if (isset($tokenResponse['refresh_token'])) {
            $html .= '<h3>✅ Refresh Token:</h3>
                     <div style="background: #e8f5e8; padding: 15px; border-radius: 5px; font-family: monospace; word-break: break-all;">
                        GOOGLE_REFRESH_TOKEN=' . htmlspecialchars($tokenResponse['refresh_token']) . '
                     </div>
                     <h4>📋 Next Steps:</h4>
                     <ol>
                        <li>Copy the refresh token above</li>
                        <li>Add it to your .env file</li>
                        <li>Your Google Drive integration is ready!</li>
                     </ol>';
        } else {
            $html .= '<div style="background: #ffeaa7; padding: 15px; border-radius: 5px;">
                        <h3>⚠️ No Refresh Token</h3>
                        <p>Access token received but no refresh token. This usually happens if you have already authorized this app before.</p>
                        <p><strong>Solution:</strong> Revoke access at <a href="https://myaccount.google.com/permissions" target="_blank">Google Account Permissions</a> and try again.</p>
                      </div>';
        }
        
        if (isset($tokenResponse['access_token'])) {
            $html .= '<h3>🔑 Access Token (for testing):</h3>
                     <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; word-break: break-all;">
                        ' . htmlspecialchars(substr($tokenResponse['access_token'], 0, 100)) . '...
                     </div>';
        }
        
        $html .= '<div style="margin-top: 20px;">
                    <a href="/" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">← Back to App</a>
                  </div>
            </div>
        </body>
        </html>';
        
        return $html;
        
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
})->name('google.token');

Route::get('/oauth/callback', function() {
    if (!request('code')) {
        return redirect('/oauth/refresh-token')->with('error', 'No authorization code received');
    }
    
    try {
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope('https://www.googleapis.com/auth/drive');
        
        $tokenResponse = $client->fetchAccessTokenWithAuthCode(request('code'));
        
        if (isset($tokenResponse['error'])) {
            return redirect('/oauth/refresh-token')->with('error', $tokenResponse['error_description']);
        }
        
        if (isset($tokenResponse['refresh_token'])) {
            return redirect('/oauth/refresh-token')->with('success', true)->with('refresh_token', $tokenResponse['refresh_token']);
        } else {
            return redirect('/oauth/refresh-token')->with('error', 'No refresh token received. Please revoke existing access and try again.');
        }
        
    } catch (Exception $e) {
        return redirect('/oauth/refresh-token')->with('error', $e->getMessage());
    }
})->name('oauth.callback');

// Quick Google Auth Test Route
Route::get('/test-google-auth', function() {
    try {
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');
        $client->addScope('https://www.googleapis.com/auth/drive');
        
        return redirect($client->createAuthUrl());
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
})->name('test.google.auth');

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
    Route::delete('/courses/{course}/materials/{material}', [MaterialController::class, 'destroy'])->name('courses.materials.destroy');

    // Material download route
    Route::get('/courses/{course}/materials/{material}/download', [MaterialController::class, 'download'])->name('courses.materials.download');

    // Course enrollment routes
    Route::get('/courses/browse', [CourseController::class, 'enrollment'])->name('courses.browse');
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
Route::get('/google-drive/auth', [GoogleAuthController::class, 'redirectToGoogle'])->name('google-drive.auth');
Route::get('/google-drive/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google-drive.callback');
