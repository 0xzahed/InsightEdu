<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Adjust layout for sidebar and main content */
        .main-content {
            margin-left: 16rem;
            /* Adjust margin to align with sidebar width */
            padding-top: 4rem;
            /* Ensure content starts below the fixed header */
            background-color: #f9fafb;
            /* Add a background color for better visibility */
            min-height: calc(100vh - 4rem);
            /* Ensure it covers the viewport height minus header */
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                /* Reset margin for smaller screens */
            }
        }

        .sidebar {
            position: fixed;
            /* Ensure the sidebar stays fixed */
            top: 4rem;
            /* Align below the header */
            left: 0;
            width: 16rem;
            /* Sidebar width */
            height: calc(100vh - 4rem);
            /* Sidebar height minus header */
            background-color: #ffffff;
            /* Sidebar background color */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Add shadow for better visibility */
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: absolute;
                /* Change position for smaller screens */
                transition: transform 0.3s ease-in-out;
                /* Smooth transition */
                z-index: 30;
            }

            .sidebar.-translate-x-full {
                transform: translateX(-100%);
                /* Hide sidebar when hidden */
            }

            .sidebar:not(.-translate-x-full) {
                transform: translateX(0);
                /* Show sidebar when visible */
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
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200 fixed w-full top-0 z-40">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Menu Toggle -->
                <div class="flex items-center">
                    <button id="sidebarToggle" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 lg:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="flex items-center ml-2 lg:ml-0">
                        <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                        <span class="ml-2 text-sm bg-purple-100 text-purple-700 px-2 py-1 rounded-full">Instructor</span>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationBtn" class="p-2 text-gray-600 hover:text-indigo-600 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-badge absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium"><?php echo e(strtoupper(substr(Auth::user()->first_name,0,1))); ?><?php echo e(strtoupper(substr(Auth::user()->last_name,0,1))); ?></span>
                            </div>
                            <div class="text-left hidden sm:block">
                                <p class="text-sm font-medium text-gray-700"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></p>
                                <p class="text-xs text-gray-500">Instructor</p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile Settings
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i>Preferences
                            </a>
                            <hr class="my-1">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar -translate-x-full lg:translate-x-0">
        <div class="flex flex-col h-full pt-16">
            <!-- Sidebar Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-medium"><?php echo e(strtoupper(substr(Auth::user()->first_name,0,1))); ?><?php echo e(strtoupper(substr(Auth::user()->last_name,0,1))); ?></span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></p>
                        <p class="text-xs text-gray-500">Instructor</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="<?php echo e(route('instructor.dashboard')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-home mr-3 text-lg"></i>
                    Dashboard
                </a>

                <a href="<?php echo e(route('courses.index')); ?>" class="nav-item active flex items-center px-4 py-3 text-sm font-medium rounded-lg bg-purple-100 text-purple-700">
                    <i class="fas fa-chalkboard-teacher mr-3 text-lg"></i>
                    My Courses
                </a>

                <a href="<?php echo e(route('students.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-users mr-3 text-lg"></i>
                    Students
                </a>

                <a href="<?php echo e(route('assignments.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-tasks mr-3 text-lg"></i>
                    Assignments
                </a>

                <a href="<?php echo e(route('exams.create')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-clipboard-check mr-3 text-lg"></i>
                    Exams
                </a>

                <a href="<?php echo e(route('gradebook.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-book-open mr-3 text-lg"></i>
                    Gradebook
                </a>

                <a href="<?php echo e(route('announcements.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-bullhorn mr-3 text-lg"></i>
                    Announcements
                </a>

                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-calendar-alt mr-3 text-lg"></i>
                    Schedule
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-4"></div>

                <button onclick="showCreateCourse()" class="nav-item w-full flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-plus-circle mr-3 text-lg"></i>
                    Create Course
                </button>

                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-chart-bar mr-3 text-lg"></i>
                    Analytics
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="px-4 py-4 border-t border-gray-200">
                <a href="#" class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-question-circle mr-3 text-lg"></i>
                    Help & Support
                </a>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden lg:hidden"></div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="px-4 sm:px-6 lg:px-8 py-8">
            <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg fade-in">
                <i class="fas fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

            </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg fade-in">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <ul class="list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Header -->
            <div class="mb-8 fade-in">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">My Courses</h1>
                <p class="text-gray-600">Create, manage, and organize all your courses in one place</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 fade-in">
                <div class="stats-card text-white rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-indigo-100 text-sm font-medium">Total Courses</p>
                            <p class="text-3xl font-bold"><?php echo e($stats['activeCourses'] ?? 0); ?></p>
                        </div>
                        <i class="fas fa-book text-3xl text-indigo-200"></i>
                    </div>
                </div>

                <div class="bg-green-500 text-white rounded-xl p-6 shadow-lg hover:bg-green-600 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Active Courses</p>
                            <p class="text-3xl font-bold"><?php echo e($stats['activeCourses'] ?? 0); ?></p>
                        </div>
                        <i class="fas fa-play-circle text-3xl text-green-200"></i>
                    </div>
                </div>

                <div class="bg-yellow-500 text-white rounded-xl p-6 shadow-lg hover:bg-yellow-600 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm font-medium">Total Students</p>
                            <p class="text-3xl font-bold"><?php echo e($stats['totalStudents'] ?? 0); ?></p>
                        </div>
                        <i class="fas fa-users text-3xl text-yellow-200"></i>
                    </div>
                </div>

                <div class="bg-blue-500 text-white rounded-xl p-6 shadow-lg hover:bg-blue-600 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">This Semester</p>
                            <p class="text-lg font-bold"><?php echo e($stats['currentSemester'] ?? 'Spring 2025'); ?></p>
                        </div>
                        <i class="fas fa-calendar text-3xl text-blue-200"></i>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 mb-8 fade-in">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        <button onclick="filterCourses('all')" class="filter-btn bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium transition-all">
                            All Courses
                        </button>
                        <button onclick="filterCourses('active')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                            Active
                        </button>
                        <button onclick="filterCourses('draft')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                            Drafts
                        </button>
                        <button onclick="filterCourses('archived')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                            Archived
                        </button>
                    </div>

                    <div class="flex gap-4">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Search courses..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                            <option>All Semesters</option>
                            <option>Spring 2025</option>
                            <option>Fall 2024</option>
                            <option>Summer 2024</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="coursesList">
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="course-card status-active bg-white rounded-xl p-6 shadow-lg border border-gray-100 fade-in">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-bold text-gray-800"><?php echo e($course->title); ?></h3>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Active</span>
                            </div>
                            <p class="text-gray-600 text-sm mb-3"><?php echo e($course->code); ?> • <?php echo e($course->semester); ?> • <?php echo e($course->schedule ?? 'Schedule TBD'); ?></p>
                            <p class="text-gray-700 mb-4"><?php echo e($course->description ?? 'Course description not available.'); ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-indigo-600"><?php echo e($course->enrolled_students ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600"><?php echo e($course->assignments()->count() ?? 0); ?></div>
                            <div class="text-xs text-gray-600">Assignments</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-600"><?php echo e($course->credits); ?></div>
                            <div class="text-xs text-gray-600">Credits</div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="flex gap-2">
                            <button onclick="manageCourse('<?php echo e($course->id); ?>')" class="action-btn flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-eye mr-2"></i>View Course
                            </button>
                            <button onclick="editCourse('<?php echo e($course->id); ?>')" class="action-btn flex-1 bg-yellow-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-yellow-700 transition-colors">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="viewStudents('<?php echo e($course->id); ?>')" class="action-btn flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                                <i class="fas fa-users mr-2"></i>Students
                            </button>
                            <button onclick="deleteCourse('<?php echo e($course->id); ?>', '<?php echo e($course->title); ?>')" class="action-btn flex-1 bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash mr-2"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-2 text-center py-12">
                    <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-800 mb-2">No Courses Found</h3>
                    <p class="text-gray-600 mb-6">You haven't created any courses yet. Start by creating your first course.</p>
                    <button onclick="showCreateCourse()" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-plus mr-2"></i>Create Your First Course
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Create Course Modal -->
    <div id="createCourseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Create New Course</h3>
                    <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form action="<?php echo e(route('courses.store')); ?>" method="POST" class="p-6 space-y-6">
                <?php echo csrf_field(); ?>
                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
                        <input type="text" name="title" placeholder="e.g., Data Structures & Algorithms"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                        <input type="text" name="code" placeholder="e.g., CSE 201"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Credits</label>
                        <select name="credits" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                            <option value="1">1 Credit</option>
                            <option value="2">2 Credits</option>
                            <option value="3" selected>3 Credits</option>
                            <option value="4">4 Credits</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                        <input type="number" name="capacity" placeholder="50" value="50" min="1" max="200"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                        <select name="semester" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                            <option value="Spring 2025" selected>Spring 2025</option>
                            <option value="Summer 2025">Summer 2025</option>
                            <option value="Fall 2025">Fall 2025</option>
                        </select>
                    </div>
                </div>

                <!-- Schedule -->
                <div>
                    <h4 class="text-lg font-medium text-gray-800 mb-4">Schedule & Location</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Days</label>
                            <select name="days" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="MW">Monday & Wednesday</option>
                                <option value="TTh">Tuesday & Thursday</option>
                                <option value="MWF">Monday, Wednesday & Friday</option>
                                <option value="Sat">Saturday</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time</label>
                            <input type="time" name="time" value="10:00"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                            <input type="text" name="room" placeholder="CSE-301"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Course Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                    <textarea name="description" rows="4" placeholder="Describe the course objectives, topics covered, and learning outcomes..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <!-- Prerequisites -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisites</label>
                    <input type="text" name="prerequisites" placeholder="e.g., CSE 101, MATH 201"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button type="button" onclick="closeCreateModal()"
                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-save mr-2"></i>Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Course Management Modal -->
    <div id="manageCourseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-6xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Manage Course: <span id="manageCourseTitle">Course Title</span></h3>
                    <button onclick="closeManageModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6">
                    <button onclick="showTab('overview')" class="tab-button active py-4 px-2 border-b-2 border-indigo-500 font-medium text-sm">
                        Overview
                    </button>
                    <button onclick="showTab('students')" class="tab-button py-4 px-2 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Students
                    </button>
                    <button onclick="showTab('materials')" class="tab-button py-4 px-2 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Materials
                    </button>
                    <button onclick="showTab('grades')" class="tab-button py-4 px-2 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Grades
                    </button>
                    <button onclick="showTab('analytics')" class="tab-button py-4 px-2 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Analytics
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div id="overview" class="tab-content">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-medium text-blue-800">Enrolled Students</h4>
                            <p class="text-2xl font-bold text-blue-600">0/50</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-medium text-green-800">Average Grade</h4>
                            <p class="text-2xl font-bold text-green-600">N/A</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-medium text-purple-800">Attendance Rate</h4>
                            <p class="text-2xl font-bold text-purple-600">N/A</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h4 class="font-medium text-gray-800 mb-2">Course Information</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p><strong>Code:</strong> <span id="courseCode">N/A</span></p>
                                <p><strong>Credits:</strong> <span id="courseCredits">N/A</span></p>
                                <p><strong>Schedule:</strong> <span id="courseSchedule">N/A</span></p>
                                <p><strong>Room:</strong> <span id="courseRoom">N/A</span></p>
                                <p><strong>Prerequisites:</strong> <span id="coursePrerequisites">N/A</span></p>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-medium text-gray-800 mb-2">Recent Activity</h4>
                            <div class="space-y-3">
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                                    <span class="text-sm">Course created successfully</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Tab -->
                <div id="students" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-medium text-gray-800">Enrolled Students (<span id="studentCount">0</span>)</h4>
                        <div class="flex space-x-3">
                            <div class="relative">
                                <input type="text" id="studentSearch" placeholder="Search students..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            <button onclick="exportStudentList()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                                <i class="fas fa-download mr-2"></i>Export List
                            </button>
                            <button onclick="sendEmailToStudents()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                <i class="fas fa-envelope mr-2"></i>Send Email
                            </button>
                        </div>
                    </div>

                    <!-- Students List -->
                    <div id="studentsList">
                        <!-- Students will be loaded here dynamically -->
                        <div class="text-center py-12">
                            <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-800 mb-2">No Students Enrolled</h3>
                            <p class="text-gray-600">Students will appear here once they enroll in this course.</p>
                        </div>
                    </div>
                </div>

                <!-- Materials Tab -->
                <div id="materials" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-medium text-gray-800">Course Materials</h4>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                            <i class="fas fa-plus mr-2"></i>Add Material
                        </button>
                    </div>

                    <div class="text-center py-12">
                        <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Materials Added</h3>
                        <p class="text-gray-600">Upload lecture notes, assignments, and other course materials here.</p>
                    </div>
                </div>

                <!-- Grades Tab -->
                <div id="grades" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-medium text-gray-800">Grade Management</h4>
                        <div class="flex space-x-3">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg">
                                <option>All Assessments</option>
                                <option>Midterm</option>
                                <option>Final</option>
                                <option>Assignments</option>
                            </select>
                            <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                                <i class="fas fa-download mr-2"></i>Export Grades
                            </button>
                        </div>
                    </div>

                    <div class="text-center py-12">
                        <i class="fas fa-chart-bar text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Grades Available</h3>
                        <p class="text-gray-600">Grades will be displayed here once students are enrolled and assessments are created.</p>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div id="analytics" class="tab-content hidden">
                    <div class="text-center py-12">
                        <i class="fas fa-analytics text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Analytics Data</h3>
                        <p class="text-gray-600">Analytics and reports will be available once the course has student activity.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div id="editCourseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Edit Course</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="editCourseForm" method="POST" class="p-6 space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
                        <input type="text" id="edit_title" name="title"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                        <input type="text" id="edit_code" name="code"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Credits</label>
                        <select id="edit_credits" name="credits" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                            <option value="1">1 Credit</option>
                            <option value="2">2 Credits</option>
                            <option value="3">3 Credits</option>
                            <option value="4">4 Credits</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                        <input type="number" id="edit_capacity" name="capacity" min="1" max="200"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                        <select id="edit_semester" name="semester" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                            <option value="Spring 2025">Spring 2025</option>
                            <option value="Summer 2025">Summer 2025</option>
                            <option value="Fall 2025">Fall 2025</option>
                        </select>
                    </div>
                </div>

                <!-- Schedule Information -->
                <div>
                    <h4 class="text-lg font-medium text-gray-800 mb-4">Schedule Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Days</label>
                            <select id="edit_days" name="days" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="">Select Days</option>
                                <option value="MWF">Monday, Wednesday, Friday</option>
                                <option value="TTh">Tuesday, Thursday</option>
                                <option value="MW">Monday, Wednesday</option>
                                <option value="WF">Wednesday, Friday</option>
                                <option value="Daily">Daily</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time</label>
                            <input type="time" id="edit_time" name="time"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                            <input type="text" id="edit_room" name="room"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Course Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                    <textarea id="edit_description" name="description" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <!-- Prerequisites -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisites</label>
                    <input type="text" id="edit_prerequisites" name="prerequisites"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button type="button" onclick="closeEditModal()"
                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-save mr-2"></i>Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteCourseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Delete Course</h3>
                        <p class="text-sm text-gray-600">This action cannot be undone.</p>
                    </div>
                </div>

                <p class="text-gray-700 mb-6">Are you sure you want to delete the course "<span id="deleteCourseTitle" class="font-semibold"></span>"? All related assignments, grades, and student enrollments will be permanently removed.</p>

                <div class="flex justify-end space-x-4">
                    <button onclick="closeDeleteModal()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <form id="deleteCourseForm" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>Delete Course
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Data for JavaScript -->
    <script>
        // Blade directive - VS Code may show warnings but this works correctly
        window.coursesData = <?php echo json_encode($courses, 15, 512) ?>;
    </script>

    <script>
        // Modal functions
        function showCreateCourse() {
            const modal = document.getElementById('createCourseModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCreateModal() {
            const modal = document.getElementById('createCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function manageCourse(courseId) {
            // Navigate to the instructor course details page
            window.location.href = `/courses/${courseId}/details`;
        }

        function closeManageModal() {
            document.getElementById('manageCourseModal').classList.add('hidden');
        }

        function editCourse(courseId) {
            // Fetch course data via AJAX
            fetch(`/courses/${courseId}/edit`)
                .then(response => response.json())
                .then(course => {
                    // Populate edit form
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

                    // Set form action URL
                    document.getElementById('editCourseForm').action = `/courses/${courseId}`;

                    // Show modal
                    const modal = document.getElementById('editCourseModal');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                })
                .catch(error => {
                    console.error('Error loading course data:', error);
                    alert('Error loading course data. Please try again.');
                });
        }

        function closeEditModal() {
            const modal = document.getElementById('editCourseModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function deleteCourse(courseId, courseTitle) {
            document.getElementById('deleteCourseTitle').textContent = courseTitle;
            document.getElementById('deleteCourseForm').action = `/courses/${courseId}`;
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
            loadStudents(courseId);
        }

        // Load students for a course
        function loadStudents(courseId) {
            // Find course data from window global variable
            const courses = window.coursesData || [];
            const course = courses.find(c => c.id == courseId);

            if (!course) return;

            const studentsList = document.getElementById('studentsList');
            const studentCount = document.getElementById('studentCount');

            if (course.students && course.students.length > 0) {
                studentCount.textContent = course.students.length;

                let studentsHTML = `
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <div class="grid grid-cols-12 gap-4 font-medium text-gray-700 text-sm">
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
                        <div class="student-row px-6 py-4 hover:bg-gray-50">
                            <div class="grid grid-cols-12 gap-4 items-center">
                                <div class="col-span-1 text-sm text-gray-500">${index + 1}</div>
                                <div class="col-span-3">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white text-xs font-medium">
                                                ${(student.first_name?.[0] || '') + (student.last_name?.[0] || '')}
                                            </span>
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

                studentsHTML += `
                        </div>
                    </div>
                `;

                studentsList.innerHTML = studentsHTML;
            } else {
                studentCount.textContent = '0';
                studentsList.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Students Enrolled</h3>
                        <p class="text-gray-600">Students will appear here once they enroll in this course.</p>
                    </div>
                `;
            }
        }

        // Student management functions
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
                // Make AJAX request to remove student
                fetch(`/courses/${courseId}/students/${studentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(`${studentName} has been removed from the course.`);
                            loadStudents(courseId); // Reload the students list
                        } else {
                            alert('Error removing student. Please try again.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error removing student. Please try again.');
                    });
            }
        }

        // Search functionality for students
        document.addEventListener('DOMContentLoaded', function() {
            const studentSearch = document.getElementById('studentSearch');
            if (studentSearch) {
                studentSearch.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const studentRows = document.querySelectorAll('.student-row');

                    studentRows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to course cards
            const cards = document.querySelectorAll('.course-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in');
                }, index * 100);
            });
        });

        // Sidebar toggle functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle && sidebar && sidebarOverlay) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('-translate-x-full');
                sidebarOverlay.classList.toggle('hidden');
            });

            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
            });

            // Profile dropdown functionality
            const profileBtn = document.getElementById('profileBtn');
            const profileMenu = document.getElementById('profileMenu');

            if (profileBtn && profileMenu) {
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
            }

            // Navigation menu active state
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');

                    // Only prevent default for placeholder links, allow real navigation
                    if (href === '#') {
                        e.preventDefault();

                        // Remove active class from all items
                        navItems.forEach(nav => {
                            nav.classList.remove('active', 'bg-purple-100', 'text-purple-700');
                            nav.classList.add('text-gray-600');
                        });

                        // Add active class to clicked item (only for placeholder links)
                        this.classList.add('active', 'bg-purple-100', 'text-purple-700');
                        this.classList.remove('text-gray-600');
                    }
                    // For real URLs, allow normal navigation - no preventDefault()

                    // Close sidebar on mobile after selection (but keep it open on desktop)
                    if (window.innerWidth < 1024) {
                        sidebar.classList.add('-translate-x-full');
                        sidebarOverlay.classList.add('hidden');
                    }
                });
            });
        }
    </script>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/courses/manage.blade.php ENDPATH**/ ?>