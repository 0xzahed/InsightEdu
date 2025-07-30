<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Courses - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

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
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: absolute;
                transition: transform 0.3s ease-in-out;
                z-index: 30;
            }

            .sidebar.-translate-x-full {
                transform: translateX(-100%);
            }

            .sidebar:not(.-translate-x-full) {
                transform: translateX(0);
            }
        }

        .course-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            border-left-color: #667eea;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .modal {
            backdrop-filter: blur(10px);
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <nav class="fixed top-0 z-40 w-full bg-white border-b border-gray-200 shadow-lg">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <button id="sidebarToggle" class="p-2 text-gray-600 rounded-md hover:text-indigo-600 hover:bg-gray-100 lg:hidden">
                        <i class="text-xl fas fa-bars"></i>
                    </button>
                    <div class="flex items-center ml-2 lg:ml-0">
                        <i class="mr-3 text-2xl text-indigo-600 fas fa-graduation-cap"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                        <span class="px-2 py-1 ml-2 text-sm text-purple-700 bg-purple-100 rounded-full">Instructor</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button id="notificationBtn" class="relative p-2 text-gray-600 hover:text-indigo-600">
                            <i class="text-xl fas fa-bell"></i>
                            <span class="absolute flex items-center justify-center w-3 h-3 text-xs text-white bg-red-500 rounded-full notification-badge -top-1 -right-1">3</span>
                        </button>
                    </div>
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center p-2 space-x-3 rounded-lg hover:bg-gray-100">
                            <div class="flex items-center justify-center w-8 h-8 bg-purple-600 rounded-full">
                                <span class="text-sm font-medium text-white">{{ strtoupper(substr(Auth::user()->first_name,0,1)) }}{{ strtoupper(substr(Auth::user()->last_name,0,1)) }}</span>
                            </div>
                            <div class="hidden text-left sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                <p class="text-xs text-gray-500">Instructor</p>
                            </div>
                            <i class="text-gray-400 fas fa-chevron-down"></i>
                        </button>
                        <div id="profileMenu" class="absolute right-0 z-50 hidden w-48 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="mr-2 fas fa-user"></i>Profile Settings
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="mr-2 fas fa-cog"></i>Preferences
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
    <div id="sidebar" class="-translate-x-full sidebar lg:translate-x-0">
        <div class="flex flex-col h-full pt-4"> <!-- Reduced top padding from pt-16 to pt-4 -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 bg-purple-600 rounded-full">
                        <span class="font-medium text-white">
                            {{ strtoupper(substr(Auth::user()->first_name,0,1)) }}{{ strtoupper(substr(Auth::user()->last_name,0,1)) }}
                        </span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800">
                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </p>
                        <p class="text-xs text-gray-500">Instructor</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('instructor.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-home"></i>Dashboard
                </a>
                <a href="{{ route('courses.manage') }}" class="flex items-center px-4 py-3 text-sm font-medium text-purple-700 bg-purple-100 rounded-lg nav-item active">
                    <i class="mr-3 text-lg fas fa-chalkboard-teacher"></i>My Courses
                </a>
                <a href="{{ route('students.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-users"></i>Students
                </a>
                <a href="{{ route('assignments.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-tasks"></i>Assignments
                </a>
                <a href="{{ route('exams.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-clipboard-check"></i>Exams
                </a>
                <a href="{{ route('gradebook.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-book-open"></i>Gradebook
                </a>
                <a href="{{ route('announcements.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-bullhorn"></i>Announcements
                </a>
                <a href="#" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-calendar-alt"></i>Schedule
                </a>
                <div class="my-4 border-t border-gray-200"></div>
                <button onclick="openCreateModal()" class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-plus-circle"></i>Create Course
                </button>
                <a href="#" class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg nav-item hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-chart-bar"></i>Analytics
                </a>
            </nav>
            <div class="px-4 py-4 border-t border-gray-200">
                <a href="#" class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="mr-3 text-lg fas fa-question-circle"></i>Help & Support
                </a>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="fixed inset-0 z-20 hidden bg-black bg-opacity-50 lg:hidden"></div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="px-4 py-3 mb-6 text-green-700 border border-green-200 rounded-lg bg-green-50 fade-in">
                <i class="mr-2 fas fa-check-circle"></i>{{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="px-4 py-3 mb-6 text-red-700 border border-red-200 rounded-lg bg-red-50 fade-in">
                <i class="mr-2 fas fa-exclamation-circle"></i>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Header -->
            <div class="mb-8 fade-in">
                <h1 class="mb-2 text-4xl font-bold text-gray-800">My Courses</h1>
                <p class="text-gray-600">Create, manage, and organize all your courses in one place</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-4 fade-in">
                <div class="p-6 text-white shadow-lg stats-card rounded-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-indigo-100">Total Courses</p>
                            <p class="text-3xl font-bold">{{ $stats['activeCourses'] ?? 0 }}</p>
                        </div>
                        <i class="text-3xl text-indigo-200 fas fa-book"></i>
                    </div>
                </div>
                <div class="p-6 text-white transition-colors bg-green-500 shadow-lg rounded-xl hover:bg-green-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-green-100">Active Courses</p>
                            <p class="text-3xl font-bold">{{ $stats['activeCourses'] ?? 0 }}</p>
                        </div>
                        <i class="text-3xl text-green-200 fas fa-play-circle"></i>
                    </div>
                </div>
                <div class="p-6 text-white transition-colors bg-yellow-500 shadow-lg rounded-xl hover:bg-yellow-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-yellow-100">Total Students</p>
                            <p class="text-3xl font-bold">{{ $stats['totalStudents'] ?? 0 }}</p>
                        </div>
                        <i class="text-3xl text-yellow-200 fas fa-users"></i>
                    </div>
                </div>
                <div class="p-6 text-white transition-colors bg-blue-500 shadow-lg rounded-xl hover:bg-blue-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-blue-100">This Semester</p>
                            <p class="text-lg font-bold">{{ $stats['currentSemester'] ?? 'Spring 2025' }}</p>
                        </div>
                        <i class="text-3xl text-blue-200 fas fa-calendar"></i>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="p-6 mb-8 bg-white border border-gray-100 shadow-lg rounded-xl fade-in">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <button onclick="filterCourses('all')" class="px-4 py-2 font-medium text-white transition-all bg-indigo-600 rounded-lg filter-btn">All Courses</button>
                        <button onclick="filterCourses('active')" class="px-4 py-2 font-medium text-gray-700 transition-all bg-gray-100 rounded-lg filter-btn hover:bg-gray-200">Active</button>
                        <button onclick="filterCourses('draft')" class="px-4 py-2 font-medium text-gray-700 transition-all bg-gray-100 rounded-lg filter-btn hover:bg-gray-200">Drafts</button>
                        <button onclick="filterCourses('archived')" class="px-4 py-2 font-medium text-gray-700 transition-all bg-gray-100 rounded-lg filter-btn hover:bg-gray-200">Archived</button>
                    </div>
                    <div class="flex gap-4">
                        <div class="relative">
                            <i class="absolute text-gray-400 transform -translate-y-1/2 fas fa-search left-3 top-1/2"></i>
                            <input type="text" id="courseSearch" placeholder="Search courses..." class="py-2 pl-10 pr-4 transition-colors border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>
                        <select class="px-4 py-2 transition-colors border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                            <option>All Semesters</option>
                            <option>Spring 2025</option>
                            <option>Fall 2024</option>
                            <option>Summer 2024</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2" id="coursesList">
                @forelse($courses as $course)
                <div class="p-6 bg-white border border-gray-100 shadow-lg course-card status-{{ $course->status ?? 'active' }} rounded-xl fade-in">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-bold text-gray-800">{{ $course->title }}</h3>
                                <span class="px-3 py-1 text-sm font-medium {{ $course->status === 'archived' ? 'text-gray-800 bg-gray-100' : ($course->status === 'draft' ? 'text-yellow-800 bg-yellow-100' : 'text-green-800 bg-green-100') }} rounded-full">{{ ucfirst($course->status ?? 'Active') }}</span>
                            </div>
                            <p class="mb-3 text-sm text-gray-600">{{ $course->code }}</p>
                            @if($course->prerequisites)
                            <p class="mb-3 text-sm text-gray-500"><strong>Prerequisites:</strong> {{ $course->prerequisites }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-indigo-600">{{ $course->students()->count() }}</div>
                            <div class="text-xs text-gray-600">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $course->assignments()->count() }}</div>
                            <div class="text-xs text-gray-600">Assignments</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-600">{{ $course->capacity ?? 50 }}</div>
                            <div class="text-xs text-gray-600">Capacity</div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex gap-2">
                            <a href="{{ route('courses.show', $course->id) }}" class="flex-1 px-4 py-2 font-medium text-center text-white transition-colors bg-indigo-600 rounded-lg action-btn hover:bg-indigo-700">
                                <i class="mr-2 fas fa-eye"></i>View Course
                            </a>
                            <button
                                onclick="openEditModal(this)"
                                data-course-id="{{ $course->id }}"
                                data-course-title="{{ $course->title }}"
                                data-course-code="{{ $course->code }}"
                                data-course-prerequisites="{{ $course->prerequisites }}"
                                data-course-capacity="{{ $course->capacity }}"
                                data-course-password="{{ $course->password }}"
                                class="flex-1 px-4 py-2 font-medium text-center text-white transition-colors bg-yellow-600 rounded-lg action-btn hover:bg-yellow-700">
                                <i class="mr-2 fas fa-edit"></i>Edit
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="viewStudents('{{ $course->id }}')" class="flex-1 px-4 py-2 font-medium text-white transition-colors bg-blue-600 rounded-lg action-btn hover:bg-blue-700">
                                <i class="mr-2 fas fa-users"></i>Students
                            </button>
                            <form method="POST" action="{{ route('courses.destroy', $course->id) }}" class="flex-1" onsubmit="return confirm('Are you sure you want to delete {{ $course->title }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-4 py-2 font-medium text-white transition-colors bg-red-600 rounded-lg action-btn hover:bg-red-700">
                                    <i class="mr-2 fas fa-trash"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-2 py-16 text-center text-gray-400">
                    <i class="mb-4 text-4xl fas fa-inbox"></i>
                    <p class="text-lg">No courses found.</p>
                    <p class="mt-2 text-sm">Create your first course to get started!</p>
                    <button onclick="openCreateModal()" class="inline-block px-6 py-2 mt-4 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                        <i class="mr-2 fas fa-plus"></i>Create Course
                    </button>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Course Management Modal -->
    <div id="manageCourseModal" class="fixed inset-0 z-50 items-center justify-center hidden p-4 bg-black bg-opacity-50 modal">
        <div class="bg-white rounded-xl max-w-6xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-800">Manage Course: <span id="manageCourseTitle">Course Title</span></h3>
                    <button onclick="closeManageModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="text-xl fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="border-b border-gray-200">
                <nav class="flex px-6 space-x-8">
                    <button onclick="showTab('overview')" class="px-2 py-4 text-sm font-medium border-b-2 border-indigo-500 tab-button active">Overview</button>
                    <button onclick="showTab('students')" class="px-2 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent tab-button hover:text-gray-700">Students</button>
                    <button onclick="showTab('materials')" class="px-2 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent tab-button hover:text-gray-700">Materials</button>
                    <button onclick="showTab('grades')" class="px-2 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent tab-button hover:text-gray-700">Grades</button>
                    <button onclick="showTab('analytics')" class="px-2 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent tab-button hover:text-gray-700">Analytics</button>
                </nav>
            </div>
            <div class="p-6">
                <div id="overview" class="tab-content">
                    <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-3">
                        <div class="p-4 rounded-lg bg-blue-50">
                            <h4 class="font-medium text-blue-800">Enrolled Students</h4>
                            <p class="text-2xl font-bold text-blue-600">45/50</p>
                        </div>
                        <div class="p-4 rounded-lg bg-green-50">
                            <h4 class="font-medium text-green-800">Average Grade</h4>
                            <p class="text-2xl font-bold text-green-600">85%</p>
                        </div>
                        <div class="p-4 rounded-lg bg-purple-50">
                            <h4 class="font-medium text-purple-800">Attendance Rate</h4>
                            <p class="text-2xl font-bold text-purple-600">92%</p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <h4 class="mb-2 font-medium text-gray-800">Course Information</h4>
                            <div class="p-4 rounded-lg bg-gray-50">
                                <p><strong>Code:</strong> <span id="courseCode">CS201</span></p>
                                <p><strong>Credits:</strong> <span id="courseCredits">3</span></p>
                                <p><strong>Schedule:</strong> <span id="courseSchedule">MWF 10:00 AM</span></p>
                                <p><strong>Room:</strong> <span id="courseRoom">Room 101</span></p>
                                <p><strong>Prerequisites:</strong> <span id="coursePrerequisites">CS101</span></p>
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-2 font-medium text-gray-800">Recent Activity</h4>
                            <div class="space-y-3">
                                <div class="flex items-center p-3 rounded-lg bg-gray-50">
                                    <i class="mr-3 text-blue-600 fas fa-info-circle"></i>
                                    <span class="text-sm">Course created successfully</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="students" class="hidden tab-content">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="font-medium text-gray-800">Enrolled Students (<span id="studentCount">2</span>)</h4>
                        <div class="flex space-x-3">
                            <div class="relative">
                                <input type="text" id="studentSearch" placeholder="Search students..." class="py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                                <i class="absolute text-gray-400 transform -translate-y-1/2 fas fa-search left-3 top-1/2"></i>
                            </div>
                            <button onclick="exportStudentList()" class="px-4 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700">
                                <i class="mr-2 fas fa-download"></i>Export List
                            </button>
                            <button onclick="sendEmailToStudents()" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                <i class="mr-2 fas fa-envelope"></i>Send Email
                            </button>
                        </div>
                    </div>
                    <div id="studentsList">
                        <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                                <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-700">
                                    <div class="col-span-1">#</div>
                                    <div class="col-span-3">Student Name</div>
                                    <div class="col-span-2">Student ID</div>
                                    <div class="col-span-3">Email</div>
                                    <div class="col-span-2">Enrolled Date</div>
                                    <div class="col-span-1">Actions</div>
                                </div>
                            </div>
                            <div class="divide-y divide-gray-200">
                                <div class="px-6 py-4 student-row hover:bg-gray-50">
                                    <div class="grid items-center grid-cols-12 gap-4">
                                        <div class="col-span-1 text-sm text-gray-500">1</div>
                                        <div class="col-span-3">
                                            <div class="flex items-center">
                                                <div class="flex items-center justify-center w-8 h-8 mr-3 bg-indigo-600 rounded-full">
                                                    <span class="text-xs font-medium text-white">AS</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Alice Smith</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-sm text-gray-600">STU001</span>
                                        </div>
                                        <div class="col-span-3">
                                            <span class="text-sm text-gray-600">alice.smith@example.com</span>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-sm text-gray-500">01/15/2025</span>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex space-x-2">
                                                <button onclick="viewStudentProfile('1')" class="text-blue-600 hover:text-blue-700" title="View Profile">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button onclick="sendEmailToStudent('1', 'alice.smith@example.com')" class="text-green-600 hover:text-green-700" title="Send Email">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                                <button onclick="removeStudent('1', 'Alice Smith', '1')" class="text-red-600 hover:text-red-700" title="Remove Student">
                                                    <i class="fas fa-user-minus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-6 py-4 student-row hover:bg-gray-50">
                                    <div class="grid items-center grid-cols-12 gap-4">
                                        <div class="col-span-1 text-sm text-gray-500">2</div>
                                        <div class="col-span-3">
                                            <div class="flex items-center">
                                                <div class="flex items-center justify-center w-8 h-8 mr-3 bg-indigo-600 rounded-full">
                                                    <span class="text-xs font-medium text-white">BJ</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Bob Johnson</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-sm text-gray-600">STU002</span>
                                        </div>
                                        <div class="col-span-3">
                                            <span class="text-sm text-gray-600">bob.johnson@example.com</span>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-sm text-gray-500">01/16/2025</span>
                                        </div>
                                        <div class="col-span-1">
                                            <div class="flex space-x-2">
                                                <button onclick="viewStudentProfile('2')" class="text-blue-600 hover:text-blue-700" title="View Profile">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button onclick="sendEmailToStudent('2', 'bob.johnson@example.com')" class="text-green-600 hover:text-green-700" title="Send Email">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                                <button onclick="removeStudent('2', 'Bob Johnson', '1')" class="text-red-600 hover:text-red-700" title="Remove Student">
                                                    <i class="fas fa-user-minus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="materials" class="hidden tab-content">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="font-medium text-gray-800">Course Materials</h4>
                        <button onclick="alert('Add material functionality not implemented')" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                            <i class="mr-2 fas fa-plus"></i>Add Material
                        </button>
                    </div>
                    <div class="py-12 text-center">
                        <i class="mb-4 text-6xl text-gray-300 fas fa-file-alt"></i>
                        <h3 class="mb-2 text-lg font-medium text-gray-800">No Materials Added</h3>
                        <p class="text-gray-600">Upload lecture notes, assignments, and other course materials here.</p>
                    </div>
                </div>
                <div id="grades" class="hidden tab-content">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="font-medium text-gray-800">Grade Management</h4>
                        <div class="flex space-x-3">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg">
                                <option>All Assessments</option>
                                <option>Midterm</option>
                                <option>Final</option>
                                <option>Assignments</option>
                            </select>
                            <button onclick="alert('Export grades functionality not implemented')" class="px-4 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700">
                                <i class="mr-2 fas fa-download"></i>Export Grades
                            </button>
                        </div>
                    </div>
                    <div class="py-12 text-center">
                        <i class="mb-4 text-6xl text-gray-300 fas fa-chart-bar"></i>
                        <h3 class="mb-2 text-lg font-medium text-gray-800">No Grades Available</h3>
                        <p class="text-gray-600">Grades will be displayed here once students are enrolled and assessments are created.</p>
                    </div>
                </div>
                <div id="analytics" class="hidden tab-content">
                    <div class="py-12 text-center">
                        <i class="mb-4 text-6xl text-gray-300 fas fa-analytics"></i>
                        <h3 class="mb-2 text-lg font-medium text-gray-800">No Analytics Data</h3>
                        <p class="text-gray-600">Analytics and reports will be available once the course has student activity.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Course Modal -->
    <div id="createCourseModal" class="fixed inset-0 z-50 items-center justify-center hidden p-4 bg-black bg-opacity-50 modal">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-800">Create New Course</h3>
                    <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="text-xl fas fa-times"></i>
                    </button>
                </div>
            </div>
            <form action="{{ route('courses.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <!-- Course Name and Code -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Course Name</label>
                        <input type="text" name="title" placeholder="e.g., Data Structures & Algorithms" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Course Code</label>
                        <input type="text" name="code" placeholder="e.g., CSE 201" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <!-- Prerequisite Courses and Student Capacity -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Prerequisite Courses</label>
                        <input type="text" name="prerequisites" placeholder="e.g., CSE 101, MATH 205" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <p class="text-sm text-gray-500 mt-1">Enter prerequisite course codes separated by commas</p>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Student Capacity</label>
                        <input type="number" name="capacity" placeholder="50" min="1" max="200" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <!-- Course Password -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">Course Password</label>
                    <input type="text" name="password" placeholder="Enter password for course enrollment" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    <p class="text-sm text-gray-500 mt-1">Students will need this password to enroll in the course</p>
                </div>

                <div class="flex justify-end pt-4 space-x-3 border-t border-gray-200">
                    <button type="button" onclick="closeCreateModal()" class="px-6 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                        <i class="mr-2 fas fa-plus"></i>Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div id="editCourseModal" class="fixed inset-0 z-50 items-center justify-center hidden p-4 bg-black bg-opacity-50 modal">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-800">Edit Course</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="text-xl fas fa-times"></i>
                    </button>
                </div>
            </div>
            <form id="editCourseForm" class="p-6 space-y-6" onsubmit="handleEditSubmit(event)">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_course_id" name="course_id">

                <!-- Course Name and Code -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Course Name</label>
                        <input type="text" id="edit_title" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Course Code</label>
                        <input type="text" id="edit_code" name="code" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <!-- Prerequisites and Capacity -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Prerequisite Courses</label>
                        <input type="text" id="edit_prerequisites" name="prerequisites" placeholder="e.g., CSE 101, MATH 205" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <p class="text-sm text-gray-500 mt-1">Enter prerequisite course codes separated by commas</p>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Student Capacity</label>
                        <input type="number" id="edit_capacity" name="capacity" min="1" max="200" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <!-- Course Password -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">Course Password</label>
                    <input type="text" id="edit_password" name="password" placeholder="Enter password for course enrollment" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    <p class="text-sm text-gray-500 mt-1">Students will need this password to enroll in the course</p>
                </div>
                <div class="flex justify-end pt-6 space-x-4 border-t border-gray-200">
                    <button type="button" onclick="closeEditModal()" class="px-6 py-3 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-6 py-3 font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                        <i class="mr-2 fas fa-save"></i>Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteCourseModal" class="fixed inset-0 z-50 items-center justify-center hidden p-4 bg-black bg-opacity-50 modal">
        <div class="w-full max-w-md bg-white rounded-xl">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="flex items-center justify-center w-12 h-12 mr-4 bg-red-100 rounded-full">
                        <i class="text-xl text-red-600 fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Delete Course</h3>
                        <p class="text-sm text-gray-600">This action cannot be undone.</p>
                    </div>
                </div>
                <p class="mb-6 text-gray-700">Are you sure you want to delete the course "<span id="deleteCourseTitle" class="font-semibold"></span>"? All related assignments, grades, and student enrollments will be permanently removed.</p>
                <div class="flex justify-end space-x-4">
                    <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button onclick="alert('Course deleted successfully')" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">
                        <i class="mr-2 fas fa-trash"></i>Delete Course
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample course data
        const coursesData = [{
                id: 1,
                title: "Data Structures & Algorithms",
                code: "CS201",
                semester: "Spring 2025",
                schedule: "MWF 10:00 AM",
                description: "Learn fundamental data structures and algorithms for efficient problem-solving.",
                enrolled_students: 45,
                assignments_count: 5,
                credits: 3,
                capacity: 50,
                days: "MWF",
                time: "10:00",
                room: "Room 101",
                prerequisites: "CS101",
                students: [{
                        id: 1,
                        first_name: "Alice",
                        last_name: "Smith",
                        user_id: "STU001",
                        email: "alice.smith@example.com",
                        pivot: {
                            created_at: "2025-01-15"
                        }
                    },
                    {
                        id: 2,
                        first_name: "Bob",
                        last_name: "Johnson",
                        user_id: "STU002",
                        email: "bob.johnson@example.com",
                        pivot: {
                            created_at: "2025-01-16"
                        }
                    }
                ]
            },
            {
                id: 2,
                title: "Web Development",
                code: "CS401",
                semester: "Spring 2025",
                schedule: "TTh 2:00 PM",
                description: "Master modern web development with HTML, CSS, and JavaScript.",
                enrolled_students: 38,
                assignments_count: 3,
                credits: 3,
                capacity: 50,
                days: "TTh",
                time: "14:00",
                room: "Room 202",
                prerequisites: "CS101",
                students: []
            }
        ];

        // Modal and Tab Functions
        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active', 'border-indigo-500');
                btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700');
            });
            document.getElementById(tabId).classList.remove('hidden');
            document.querySelector(`button[onclick="showTab('${tabId}')"]`).classList.add('active', 'border-indigo-500');
            document.querySelector(`button[onclick="showTab('${tabId}')"]`).classList.remove('border-transparent', 'text-gray-500');
        }

        function manageCourse(courseId) {
            const course = coursesData.find(c => c.id == courseId);
            if (course) {
                document.getElementById('manageCourseTitle').textContent = course.title;
                document.getElementById('courseCode').textContent = course.code;
                document.getElementById('courseCredits').textContent = course.credits;
                document.getElementById('courseSchedule').textContent = course.schedule;
                document.getElementById('courseRoom').textContent = course.room;
                document.getElementById('coursePrerequisites').textContent = course.prerequisites;
                const modal = document.getElementById('manageCourseModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                showTab('overview');
                loadStudents(courseId);
            }
        }

        function closeManageModal() {
            const modal = document.getElementById('manageCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function editCourse(courseId) {
            const course = coursesData.find(c => c.id == courseId);
            if (course) {
                document.getElementById('edit_title').value = course.title;
                document.getElementById('edit_code').value = course.code;
                document.getElementById('edit_credits').value = course.credits;
                document.getElementById('edit_capacity').value = course.capacity;
                document.getElementById('edit_semester').value = course.semester;
                document.getElementById('edit_days').value = course.days || '';
                document.getElementById('edit_time').value = course.time || '';
                document.getElementById('edit_room').value = course.room || '';
                document.getElementById('edit_description').value = course.description || '';
                document.getElementById('edit_prerequisites').value = course.prerequisites || '';
                const modal = document.getElementById('editCourseModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeEditModal() {
            const modal = document.getElementById('editCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('editCourseForm').reset();
        }

        function openCreateModal() {
            const modal = document.getElementById('createCourseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCreateModal() {
            const modal = document.getElementById('createCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEditModal(button) {
            const courseId = button.getAttribute('data-course-id');
            const title = button.getAttribute('data-course-title');
            const courseCode = button.getAttribute('data-course-code');
            const prerequisites = button.getAttribute('data-course-prerequisites');
            const capacity = button.getAttribute('data-course-capacity');
            const password = button.getAttribute('data-course-password');

            document.getElementById('edit_course_id').value = courseId;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_code').value = courseCode;
            document.getElementById('edit_prerequisites').value = prerequisites || '';
            document.getElementById('edit_capacity').value = capacity || '';
            document.getElementById('edit_password').value = password || '';

            const modal = document.getElementById('editCourseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function handleEditSubmit(event) {
            event.preventDefault();

            const form = document.getElementById('editCourseForm');
            const formData = new FormData(form);
            const courseId = document.getElementById('edit_course_id').value;

            fetch(`/courses/${courseId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        title: formData.get('title'),
                        course_code: formData.get('course_code'),
                        description: formData.get('description'),
                        credits: formData.get('credits'),
                        schedule: formData.get('schedule'),
                        location: formData.get('location'),
                        max_students: formData.get('max_students')
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeEditModal();
                        location.reload(); // Reload to show changes
                    } else {
                        alert('Error updating course: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating course. Please try again.');
                });
        }

        function deleteCourse(courseId, courseTitle) {
            document.getElementById('deleteCourseTitle').textContent = courseTitle;
            const modal = document.getElementById('deleteCourseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function viewStudents(courseId) {
            manageCourse(courseId);
            showTab('students');
        }

        function loadStudents(courseId) {
            const course = coursesData.find(c => c.id == courseId);
            const studentsList = document.getElementById('studentsList');
            const studentCount = document.getElementById('studentCount');
            if (course && course.students && course.students.length > 0) {
                studentCount.textContent = course.students.length;
                let studentsHTML = `
                    <div class="overflow-hidden bg-white border border-gray-200 rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-700">
                                <div class="col-span-1">#</div>
                                <div class="col-span-3">Student Name</div>
                                <div class="col-span-2">Student ID</div>
                                <div class="col-span-3">Email</div>
                                <div class="col-span-2">Enrolled Date</div>
                                <div class="col-span-1">Actions</div>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-200">
                `;
                course.students.forEach((student, index) => {
                    const enrolledDate = student.pivot?.created_at ? new Date(student.pivot.created_at).toLocaleDateString() : 'N/A';
                    studentsHTML += `
                        <div class="px-6 py-4 student-row hover:bg-gray-50">
                            <div class="grid items-center grid-cols-12 gap-4">
                                <div class="col-span-1 text-sm text-gray-500">${index + 1}</div>
                                <div class="col-span-3">
                                    <div class="flex items-center">
                                        <div class="flex items-center justify-center w-8 h-8 mr-3 bg-indigo-600 rounded-full">
                                            <span class="text-xs font-medium text-white">${(student.first_name?.[0] || '') + (student.last_name?.[0] || '')}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">${student.first_name || ''} ${student.last_name || ''}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-sm text-gray-600">${student.user_id || 'N/A'}</span>
                                </div>
                                <div class="col-span-3">
                                    <span class="text-sm text-gray-600">${student.email || 'N/A'}</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-sm text-gray-500">${enrolledDate}</span>
                                </div>
                                <div class="col-span-1">
                                    <div class="flex space-x-2">
                                        <button onclick="viewStudentProfile('${student.id}')" class="text-blue-600 hover:text-blue-700" title="View Profile">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="sendEmailToStudent('${student.id}', '${student.email}')" class="text-green-600 hover:text-green-700" title="Send Email">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                        <button onclick="removeStudent('${student.id}', '${student.first_name} ${student.last_name}', '${courseId}')" class="text-red-600 hover:text-red-700" title="Remove Student">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                studentsHTML += `</div></div>`;
                studentsList.innerHTML = studentsHTML;
            } else {
                studentCount.textContent = '0';
                studentsList.innerHTML = `
                    <div class="py-12 text-center">
                        <i class="mb-4 text-6xl text-gray-300 fas fa-users"></i>
                        <h3 class="mb-2 text-lg font-medium text-gray-800">No Students Enrolled</h3>
                        <p class="text-gray-600">Students will appear here once they enroll in this course.</p>
                    </div>
                `;
            }
        }

        // Student Management Functions
        function exportStudentList() {
            alert('Exporting student list to CSV/Excel...');
        }

        function sendEmailToStudents() {
            alert('Opening email composer to send message to all enrolled students...');
        }

        function viewStudentProfile(studentId) {
            alert(`Opening student profile for ID: ${studentId}`);
        }

        function sendEmailToStudent(studentId, email) {
            alert(`Opening email composer to send message to: ${email}`);
        }

        function removeStudent(studentId, studentName, courseId) {
            if (confirm(`Are you sure you want to remove ${studentName} from this course?`)) {
                alert(`${studentName} has been removed from the course.`);
                loadStudents(courseId);
            }
        }

        // Filter and Search Functionality
        function filterCourses(status) {
            const cards = document.querySelectorAll('.course-card');
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            });
            document.querySelector(`button[onclick="filterCourses('${status}')"]`).classList.add('bg-indigo-600', 'text-white');
            document.querySelector(`button[onclick="filterCourses('${status}')"]`).classList.remove('bg-gray-100', 'text-gray-700');
            cards.forEach(card => {
                if (status === 'all' || card.classList.contains(`status-${status}`)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const studentSearch = document.getElementById('studentSearch');
            if (studentSearch) {
                studentSearch.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const studentRows = document.querySelectorAll('.student-row');
                    studentRows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }

            const courseSearch = document.getElementById('courseSearch');
            if (courseSearch) {
                courseSearch.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const courseCards = document.querySelectorAll('.course-card');
                    courseCards.forEach(card => {
                        const text = card.textContent.toLowerCase();
                        card.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }

            const cards = document.querySelectorAll('.course-card');
            cards.forEach((card, index) => {
                setTimeout(() => card.classList.add('fade-in'), index * 100);
            });

            // Edit Course Form Submission
            document.getElementById('editCourseForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const title = document.getElementById('edit_title').value.trim();
                const code = document.getElementById('edit_code').value.trim();
                const semester = document.getElementById('edit_semester').value;
                if (!title || !code || !semester) {
                    alert('Please fill in all required fields.');
                    return;
                }
                alert('Course updated successfully!');
                closeEditModal();
            });

            // Sidebar and Profile Dropdown
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const profileBtn = document.getElementById('profileBtn');
            const profileMenu = document.getElementById('profileMenu');

            if (sidebarToggle && sidebar && sidebarOverlay) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('-translate-x-full');
                    sidebarOverlay.classList.toggle('hidden');
                });
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                });
            }

            if (profileBtn && profileMenu) {
                profileBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', function() {
                    profileMenu.classList.add('hidden');
                });
                profileMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }

            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                        navItems.forEach(nav => {
                            nav.classList.remove('active', 'bg-purple-100', 'text-purple-700');
                            nav.classList.add('text-gray-600');
                        });
                        this.classList.add('active', 'bg-purple-100', 'text-purple-700');
                        this.classList.remove('text-gray-600');
                    }
                    if (window.innerWidth < 1024) {
                        sidebar.classList.add('-translate-x-full');
                        sidebarOverlay.classList.add('hidden');
                    }
                });
            });
        });

        // Auto-open edit modal if redirected from edit route
        @if(session('openEditModal'))
        document.addEventListener('DOMContentLoaded', function() {
            const courseId = {
                {
                    session('openEditModal')
                }
            };
            // Find the edit button for this course and trigger the modal
            const editButton = document.querySelector(`button[data-course-id="${courseId}"]`);
            if (editButton) {
                openEditModal(editButton);
            }
        });
        @endif
    </script>
</body>

</html>