<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [DashboardController::class, 'welcome']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('/student/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
    Route::get('/instructor/dashboard', [DashboardController::class, 'instructor'])->name('instructor.dashboard');

    // Course management routes
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/courses/{course}/students/{student}', [CourseController::class, 'removeStudent'])->name('courses.remove-student');

    // Course details route for instructors
    Route::get('/courses/{course}/manage', [CourseController::class, 'instructorCourseDetails'])->name('courses.instructor-details');

    // Course enrollment routes for students
    Route::get('/courses/enrollment', [CourseController::class, 'enrollment'])->name('courses.enrollment');
    Route::post('/courses/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/drop', [CourseController::class, 'drop'])->name('courses.drop');

    // Course details route for students
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('course.details');

    // Material management routes
    Route::get('/courses/{course}/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::post('/courses/{course}/materials/upload', [MaterialController::class, 'upload'])->name('materials.upload');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::get('/materials/{material}/download/google', [MaterialController::class, 'downloadFromGoogleDrive'])->name('materials.download.google');
    Route::get('/materials/{material}/download/local', [MaterialController::class, 'downloadFromLocal'])->name('materials.download.local');

    // Google Drive authorization routes
    Route::get('/google/setup', function () {
        return view('google-drive-setup');
    })->name('google.setup');
    Route::get('/google/authorize', [MaterialController::class, 'authorize'])->name('google.authorize');
    Route::get('/google/callback', [MaterialController::class, 'callback'])->name('google.callback');

    // Assignment management routes
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::post('/assignments/{assignment}/duplicate', [AssignmentController::class, 'duplicate'])->name('assignments.duplicate');

    // Assignment submission routes
    Route::get('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'processSubmission'])->name('assignments.processSubmission');
    Route::get('/assignments/{assignment}/submissions/{submission}/download/{fileIndex}', [AssignmentController::class, 'downloadSubmissionFile'])->name('assignments.downloadSubmissionFile');

    // Exam management routes
    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/create', [ExamController::class, 'create'])->name('exams.create');
    Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
    Route::get('/exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
    Route::put('/exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
    Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');

    // Exam attempt routes (for students)
    Route::get('/exams/{exam}/attempt', [ExamController::class, 'attempt'])->name('exams.attempt');
    Route::post('/exams/{exam}/save-answer', [ExamController::class, 'saveAnswer'])->name('exams.saveAnswer');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submitAttempt'])->name('exams.submit');
    Route::get('/exams/{exam}/result', [ExamController::class, 'result'])->name('exams.result');

    // Announcement routes
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

    // Students dashboard routes (for instructors)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('/students/{student}/message', [StudentController::class, 'sendMessage'])->name('students.message');
});

// Instructor routes
Route::middleware(['auth'])->group(function () {
    Route::get('/gradebook', [App\Http\Controllers\GradebookController::class, 'index'])->name('gradebook.index');
    Route::post('/gradebook/update-grade', [App\Http\Controllers\GradebookController::class, 'updateGrade'])->name('gradebook.update-grade');
});

Route::get('/test-db', function () {
    try {
        $connection = DB::connection();
        $connection->getPdo();

        // Test if we can query the database
        $users = DB::table('users')->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful!',
            'database' => config('database.default'),
            'users_count' => $users
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $e->getMessage()
        ]);
    }
});
