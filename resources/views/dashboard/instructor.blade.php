<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InsightEdu - Instructor Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .progress-bar {
            transition: width 0.5s ease;
        }

        .notification-dot {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* Adjust layout for sidebar t */
        .main-content {
            margin-left: 16rem;
            padding-top: 4rem;
            background-color: #f9fafb;
            min-height: calc(100vh - 4rem);
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }
        }

        .sidebar {
            position: fixed;
            top: 4rem;
            left: 0;
            width: 16rem;
            height: calc(100vh - 4rem);
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 30;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <nav class="fixed top-0 z-40 w-full bg-white border-b border-gray-200 shadow-lg">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Menu Toggle -->
                <div class="flex items-center">
                    <button id="sidebarToggle"
                        class="p-2 text-gray-600 rounded-md hover:text-indigo-600 hover:bg-gray-100 lg:hidden">
                        <i class="text-xl fas fa-bars"></i>
                    </button>
                    <div class="flex items-center ml-2 lg:ml-0">
                        <i class="mr-3 text-2xl text-indigo-600 fas fa-graduation-cap"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                        <span
                            class="px-2 py-1 ml-2 text-sm text-purple-700 bg-purple-100 rounded-full">Instructor</span>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">


                    <!-- Notifications -->
                    <div class="relative" id="notificationWrapper">
                        <button id="notificationBtn"
                            class="relative p-2 text-gray-600 hover:text-indigo-600 focus:outline-none">
                            <i class="text-xl fas fa-bell"></i>
                            <span
                                class="absolute w-3 h-3 bg-red-500 rounded-full notification-dot -top-1 -right-1"></span>
                        </button>
                        <!-- Notification Popup -->
                        <div id="notificationPopup"
                            class="absolute right-0 z-50 hidden mt-2 bg-white border border-gray-200 shadow-lg w-80 rounded-xl animate-fade-in">
                            <div class="flex items-center justify-between p-4 border-b border-gray-100">
                                <span class="text-base font-semibold text-gray-800">Notifications</span>
                                <button id="closeNotificationPopup"
                                    class="text-lg text-gray-400 hover:text-red-500 focus:outline-none">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="p-4 space-y-3 overflow-y-auto max-h-72">
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 text-indigo-600 bg-indigo-100 rounded-full">
                                        <i class="fas fa-bullhorn"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Midterm Exam Schedule Released</p>
                                        <p class="text-xs text-gray-500">Web Engineering • 2 hours ago</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 text-green-600 bg-green-100 rounded-full">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">New Learning Materials Uploaded</p>
                                        <p class="text-xs text-gray-500">Embedded System • 1 day ago</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 text-yellow-600 bg-yellow-100 rounded-full">
                                        <i class="fas fa-file-upload"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Assignment Due Soon</p>
                                        <p class="text-xs text-gray-500">Software Engineering • 3 days left</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center p-2 space-x-3 rounded-lg hover:bg-gray-100">
                            <div class="flex items-center justify-center w-8 h-8 bg-purple-600 rounded-full">
                                <span class="text-sm font-medium text-white">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</span>
                            </div>
                            <div class="hidden text-left sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                <p class="text-xs text-gray-500">Instructor</p>
                            </div>
                            <i class="text-gray-400 fas fa-chevron-down"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profileMenu"
                            class="absolute right-0 z-50 hidden w-48 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="mr-2 fas fa-user"></i>Profile Settings
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="mr-2 fas fa-cog"></i>Course Settings
                            </a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-sm text-left text-red-600 hover:bg-red-50">
                                    <i class="mr-2 fas fa-sign-out-alt"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <div class="flex flex-col h-full">
            <!-- Sidebar Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 bg-purple-600 rounded-full">
                        <span class="font-medium text-white">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->department ?? 'Computer Science Dept.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('instructor.dashboard') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-purple-700 bg-purple-100 rounded-lg nav-item active">
                    <i class="mr-3 text-lg fas fa-home"></i>
                    Dashboard
                </a>

                <a href="{{ route('courses.manage') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-chalkboard-teacher"></i>
                    My Courses
                </a>

                <a href="{{ route('students.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-users"></i>
                    Students
                </a>

                <a href="{{ route('assignments.index') }}" id="sidebarAssignmentsLink"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-tasks"></i>
                    Assignments
                </a>

                <a href="{{ route('exams.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-clipboard-check"></i>
                    Exams & Quizzes
                </a>

                <a href="{{ route('gradebook.index') }}" id="sidebarGradebookLink"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-chart-line"></i>
                    Gradebook
                </a>

                <a href="{{ route('announcements.index') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-bullhorn"></i>
                    Announcements
                </a>

                <a href="#"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-calendar-alt"></i>
                    Schedule
                </a>

                <!-- Divider -->
                <div class="my-4 border-t border-gray-200"></div>

                <a href="{{ route('courses.manage') }}"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-plus-circle"></i>
                    Create Course
                </a>

                <a href="#"
                    class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-chart-bar"></i>
                    Analytics
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="px-4 py-4 border-t border-gray-200">
                <a href="#"
                    class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-question-circle"></i>
                    Help & Support
                </a>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="fixed inset-0 z-20 hidden bg-black bg-opacity-50 lg:hidden"></div>

    <!-- Main Content -->
    <div class="min-h-screen pt-16 main-content lg:ml-64">
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="p-8 mb-8 text-white gradient-bg rounded-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mb-2 text-3xl font-bold">Good morning, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}, 👨‍🏫</h2>
                        <p class="text-white/90">You have {{ $pendingGrades ?? 0 }} assignments to grade and {{ $todayClasses ?? 0 }} classes scheduled today.</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="text-right">
                            <p class="text-sm text-white/80">Current Semester</p>
                            <p class="text-xl font-semibold">{{ date('F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-green-800 font-medium">Success!</h3>
                        <p class="text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-red-800 font-medium">Error</h3>
                        <p class="text-red-700 text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-4">
                <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="text-xl text-blue-600 fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Active Courses</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $courses->count() ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="text-xl text-green-600 fas fa-users"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Students</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $totalStudents ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <i class="text-xl text-orange-600 fas fa-clipboard-check"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Pending Grades</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $pendingGrades ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="text-xl text-purple-600 fas fa-calendar-check"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Today's Classes</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $todayClasses ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Grid -->
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left Column -->
                <div class="space-y-8 lg:col-span-2">
                    <!-- My Courses -->
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-800">My Courses</h3>
                                <button class="text-sm font-medium text-purple-600 hover:text-purple-700">View
                                    All</button>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @if($courses && $courses->count() > 0)
                                @foreach($courses as $course)
                                <!-- Course {{ $loop->iteration }} -->
                                <div class="flex items-center justify-between p-4 transition-colors rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <div class="flex items-center justify-center w-12 h-12 {{ $loop->first ? 'bg-blue-600' : 'bg-green-600' }} rounded-lg">
                                            <i class="text-white {{ $loop->first ? 'fas fa-laptop-code' : 'fab fa-java' }}"></i>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="font-medium text-gray-800">{{ $course->title }}</h4>
                                            <p class="text-sm text-gray-600">{{ $course->course_code }} • {{ $course->students->count() ?? 0 }} students</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-sm text-green-700 bg-green-100 rounded-full">Active</span>
                                        <p class="mt-1 text-xs text-gray-500">{{ $course->schedule ?? 'Schedule TBA' }}</p>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default courses if no data -->
                                <div class="p-4 text-center text-gray-500">
                                    <i class="mb-2 text-3xl text-gray-400 fas fa-chalkboard-teacher"></i>
                                    <p class="font-medium">No courses available</p>
                                    <p class="text-sm">Create a new course to get started.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Pending Assignments to Grade -->
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Assignments to Grade</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @if($pendingAssignments && $pendingAssignments->count() > 0)
                                @foreach($pendingAssignments as $assignment)
                                <div class="flex items-center justify-between p-4 border border-orange-200 rounded-lg bg-orange-50">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 mr-4 bg-orange-500 rounded-full"></div>
                                        <div>
                                            <h4 class="font-medium text-gray-800">{{ $assignment->title }} - Marks Pending</h4>
                                            <p class="text-sm text-gray-600">{{ $assignment->course->title }} • {{ $assignment->submissions_count ?? 0 }} submissions pending</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('gradebook.index') }}"
                                        class="px-4 py-2 text-sm font-medium text-white bg-orange-600 rounded-lg hover:bg-orange-700">
                                        Grade Now
                                    </a>
                                </div>
                                @endforeach
                                @else
                                <div class="p-4 text-center text-gray-500">
                                    <i class="mb-2 text-3xl text-green-500 fas fa-check-circle"></i>
                                    <p class="font-medium">All assignments are graded!</p>
                                    <p class="text-sm">No pending grading tasks at the moment.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Today's Schedule -->
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Today's Schedule</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @if($todaySchedule && $todaySchedule->count() > 0)
                                @foreach($todaySchedule as $schedule)
                                <div class="flex items-center p-3 border-l-4 {{ $loop->first ? 'border-blue-500 bg-blue-50' : 'border-green-500 bg-green-50' }} rounded-lg">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-800">{{ $schedule->course_name }}</h4>
                                        <p class="text-xs text-gray-600">{{ $schedule->location }} • {{ $schedule->time_range }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs text-white {{ $loop->first ? 'bg-blue-600' : 'bg-green-600' }} rounded-full">
                                        {{ $loop->first ? 'Next' : 'Later' }}
                                    </span>
                                </div>
                                @endforeach
                                @else
                                <!-- Default schedule if no data -->
                                <div class="p-4 text-center text-gray-500">
                                    <i class="mb-2 text-3xl fas fa-calendar-day"></i>
                                    <p class="font-medium">No classes scheduled</p>
                                    <p class="text-sm">Enjoy your free day!</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Student Activity -->
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @if($recentActivities && $recentActivities->count() > 0)
                                @foreach($recentActivities as $activity)
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center justify-center w-8 h-8 {{ $activity->type == 'submission' ? 'bg-blue-100' : 'bg-green-100' }} rounded-full">
                                        <i class="text-xs {{ $activity->type == 'submission' ? 'text-blue-600 fas fa-upload' : 'text-green-600 fas fa-check-circle' }}"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">{{ $activity->description }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity->time_ago }}</p>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default activities if no data -->
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                                        <i class="text-xs text-blue-600 fas fa-upload"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">No recent activity</p>
                                        <p class="text-xs text-gray-500">Student activities will appear here</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('assignments.create') }}"
                                    class="p-3 text-center transition-colors rounded-lg bg-blue-50 hover:bg-blue-100">
                                    <i class="mb-2 text-lg text-blue-600 fas fa-plus"></i>
                                    <p class="text-xs font-medium text-blue-700">Create Assignment</p>
                                </a>

                                <a href="{{ route('announcements.index') }}"
                                    class="p-3 text-center transition-colors rounded-lg bg-green-50 hover:bg-green-100">
                                    <i class="mb-2 text-lg text-green-600 fas fa-bullhorn"></i>
                                    <p class="text-xs font-medium text-green-700">Send Announcement</p>
                                </a>

                                <a href="#"
                                    class="p-3 text-center transition-colors rounded-lg bg-purple-50 hover:bg-purple-100">
                                    <i class="mb-2 text-lg text-purple-600 fas fa-chart-bar"></i>
                                    <p class="text-xs font-medium text-purple-700">View Analytics</p>
                                </a>

                                <a href="#"
                                    class="p-3 text-center transition-colors rounded-lg bg-orange-50 hover:bg-orange-100">
                                    <i class="mb-2 text-lg text-orange-600 fas fa-calendar-plus"></i>
                                    <p class="text-xs font-medium text-orange-700">Schedule Class</p>
                                </a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.add('hidden');
        });


        // Profile dropdown functionality
        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');

        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            profileMenu.classList.add('hidden');
        });

        // Prevent dropdown from closing when clicking inside it
        profileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Logout button functionality
        // Logout is now handled by form submission in the navbar

        // Notification popup functionality (same as student dashboard)
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationPopup = document.getElementById('notificationPopup');
        const closeNotificationPopup = document.getElementById('closeNotificationPopup');
        const notificationWrapper = document.getElementById('notificationWrapper');

        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationPopup.classList.toggle('hidden');
        });

        if (closeNotificationPopup) {
            closeNotificationPopup.addEventListener('click', function(e) {
                e.stopPropagation();
                notificationPopup.classList.add('hidden');
            });
        }

        document.addEventListener('click', function(e) {
            if (!notificationWrapper.contains(e.target)) {
                notificationPopup.classList.add('hidden');
            }
        });

        // Navigation menu active state
        const navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                // Allow default navigation for all sidebar links
                // Only handle UI state (active class, sidebar close) without blocking navigation
                // Remove active class from all items
                navItems.forEach(nav => {
                    nav.classList.remove('active', 'bg-purple-100', 'text-purple-700');
                    nav.classList.add('text-gray-600');
                });

                // Add active class to clicked item
                this.classList.add('active', 'bg-purple-100', 'text-purple-700');
                this.classList.remove('text-gray-600');

                // Close sidebar on mobile after selection
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.add('hidden');
                }
                // Do not prevent default, let navigation happen
            });
        });

        // Quick action buttons functionality
        const quickActionBtns = document.querySelectorAll('.bg-blue-50, .bg-green-50, .bg-purple-50, .bg-orange-50');
        quickActionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.querySelector('p').textContent;
                alert(`${action} feature will be implemented soon!`);
            });
        });

        // Grade buttons functionality
        const gradeBtns = document.querySelectorAll('button:contains("Grade Now")');
        document.querySelectorAll('button').forEach(btn => {
            if (btn.textContent.includes('Grade Now')) {
                btn.addEventListener('click', function() {
                    alert('Opening grading interface...');
                });
            }
        });

        // Simulate real-time updates
        function updateDashboard() {
            console.log('Teacher dashboard updated at:', new Date().toLocaleTimeString());
        }

        // Update dashboard every 30 seconds
        setInterval(updateDashboard, 30000);

        // Success message alert
        @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            var successMessage = @json(session('success'));
            alert(successMessage);
        });
        @endif
    </script>
</body>

</html>