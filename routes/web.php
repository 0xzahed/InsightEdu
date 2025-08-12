<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AssignmentInstructorController;
use App\Http\Controllers\AssignmentStudentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamInstructorController;
use App\Http\Controllers\ExamStudentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\CourseGroupController;
use App\Http\Controllers\EmailController;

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
Route::post('/email/send-verification', [EmailController::class, 'sendVerificationEmail'])->name('email.send.verification');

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
    // Get students for a course (instructor only)
    Route::get('/courses/{course}/students', [CourseController::class, 'getStudents'])
        ->middleware('instructor')
        ->name('courses.students.get');
    // Remove a student from a course (instructor only via AJAX/standard)
    Route::delete('/courses/{course}/students/{student}', [CourseController::class, 'removeStudent'])
        ->middleware('instructor')
        ->name('courses.students.remove');

    // Course materials routes
    Route::post('/courses/{course}/materials', [MaterialController::class, 'store'])->name('courses.materials.store');
    Route::delete('/courses/{course}/materials/{material}', [MaterialController::class, 'destroy'])->name('courses.materials.destroy');
    Route::get('/courses/{course}/materials/{material}/download', [MaterialController::class, 'download'])->name('courses.materials.download');
    Route::post('/courses/{course}/sections', [MaterialController::class, 'createSection'])->name('courses.sections.store');

    // Course enrollment routes
    Route::get('/courses/browse', [CourseController::class, 'enrollment'])->name('courses.browse');
    Route::get('/my-courses', [CourseController::class, 'enrollment'])->name('courses.enrollment');
    Route::get('/student/my-courses', [CourseController::class, 'myCourses'])->name('student.my-courses');
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enrollInCourse'])->name('courses.enroll');
    // Unenroll from a course (student)
    Route::post('/courses/{course}/unenroll', [CourseController::class, 'unenroll'])->name('courses.unenroll');
    Route::post('/courses/drop', [CourseController::class, 'drop'])->name('courses.drop');

    // Assignment routes (split by role)
    // Instructor CRUD
    Route::get('/assignments/create', [AssignmentInstructorController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [AssignmentInstructorController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{assignment}/edit', [AssignmentInstructorController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{assignment}', [AssignmentInstructorController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [AssignmentInstructorController::class, 'destroy'])->name('assignments.destroy');
    Route::post('/assignments/{assignment}/duplicate', [AssignmentInstructorController::class, 'duplicate'])->name('assignments.duplicate');
    Route::post('/assignments/{assignment}/update-marks', [AssignmentInstructorController::class, 'updateMarks'])->name('assignments.update-marks');

    // Shared routes
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');

    // Instructor: view submissions list
    Route::get('/assignments/{assignment}/submissions', [AssignmentInstructorController::class, 'submissions'])->name('assignments.submissions');
    Route::get('/assignments/submissions/{submission}/view', [AssignmentInstructorController::class, 'viewSubmission'])->name('assignments.submission.view');
    Route::get('/assignments/submissions/{submission}/download/{fileIndex}', [AssignmentInstructorController::class, 'downloadSubmissionFile'])->name('assignments.submission.download-file');
    Route::post('/assignments/submissions/{submission}/grade', [AssignmentInstructorController::class, 'gradeSubmission'])->name('assignments.grade-submission');

    // Student submission flows
    Route::post('/assignments/{assignment}/submit', [AssignmentStudentController::class, 'submit'])->name('assignments.submit');
    Route::post('/assignments/{assignment}/process-submission', [AssignmentStudentController::class, 'processSubmission'])->name('assignments.process-submission');
    Route::get('/assignment-submissions/{submission}/download', [AssignmentStudentController::class, 'downloadSubmission'])->name('assignments.download');

    // Exam routes (split by role)
    // Instructor create route placed BEFORE show to avoid shadowing by /exams/{exam}
    Route::get('/exams/create', [ExamInstructorController::class, 'create'])->middleware('instructor')->name('exams.create');
    // Shared (index/show) with numeric constraint to prevent capturing 'create'
    Route::get('/exams', [ExamController::class,'index'])->name('exams.index');
    Route::get('/exams/{exam}', [ExamController::class,'show'])->whereNumber('exam')->name('exams.show');

    // Instructor CRUD and grading
    Route::post('/exams', [ExamInstructorController::class, 'store'])->middleware('instructor')->name('exams.store');
    Route::get('/exams/{exam}/edit', [ExamInstructorController::class, 'edit'])->middleware('instructor')->name('exams.edit');
    Route::put('/exams/{exam}', [ExamInstructorController::class, 'update'])->middleware('instructor')->name('exams.update');
    Route::delete('/exams/{exam}', [ExamInstructorController::class, 'destroy'])->middleware('instructor')->name('exams.destroy');
    Route::get('/exams/{exam}/attempts', [ExamInstructorController::class, 'attempts'])->middleware('instructor')->name('exams.attempts');
    Route::get('/exams/{exam}/attempts/{attempt}', [ExamInstructorController::class, 'showAttempt'])->middleware('instructor')->name('exams.attempt-show');
    Route::post('/exams/{exam}/attempts/{attempt}/grade', [ExamInstructorController::class, 'gradeAttempt'])->middleware('instructor')->name('exams.grade-attempt');
    // Legacy simple create/store routes kept temporarily for backward compatibility; point to unified handlers
    Route::get('/exams-simple/create', [ExamInstructorController::class, 'create'])->middleware('instructor')->name('exams.create-simple');
    Route::post('/exams-simple/store', [ExamInstructorController::class, 'store'])->middleware('instructor')->name('exams.store-simple');

    // Student exam taking
    Route::get('/exams/{exam}/take', [ExamStudentController::class, 'take'])->middleware('student')->name('exams.take');
    Route::post('/exams/{exam}/submit', [ExamStudentController::class, 'submit'])->middleware('student')->name('exams.submit');
    Route::post('/exams/{exam}/save-progress', [ExamStudentController::class, 'saveProgress'])->middleware('student')->name('exams.save-progress');
    Route::post('/exams/{exam}/heartbeat', [ExamStudentController::class, 'heartbeat'])->middleware('student')->name('exams.heartbeat');
    Route::get('/exams/{exam}/result', [ExamStudentController::class, 'result'])->middleware('student')->name('exams.result');

    // Student management routes (for instructors)
    Route::resource('students', StudentController::class);

    // Announcements - Privacy controlled in controller
    Route::resource('announcements', AnnouncementController::class);

    // Help and Support routes
    Route::get('/help', [HelpController::class, 'index'])->name('help');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // Course details route
    Route::get('/courses/{course}/details', [CourseController::class, 'details'])->name('course.details');


    // Gradebook routes
    Route::get('/gradebook', [GradeController::class, 'index'])->name('gradebook.index');
    Route::post('/gradebook/update', [GradeController::class, 'updateGrade'])->name('gradebook.update');
    Route::get('/gradebook/course-data', [GradeController::class, 'courseData'])->name('gradebook.course-data');

    // AJAX: list cohorts (groups) for a course (instructor or student context)
    Route::get('/courses/{course}/groups', [CourseGroupController::class,'index'])->name('courses.groups.index');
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


