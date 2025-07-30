<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>InsightEdu - Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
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

        /* Notification Popup Styles */
        .notification-popup {
            position: fixed;
            top: 4.5rem;
            right: 1rem;
            width: 320px;
            max-height: 400px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            z-index: 9999;
            transform: translateY(-10px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .notification-popup.show {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .notification-item {
            transition: background-color 0.2s ease;
        }

        .notification-item:hover {
            background-color: #f9fafb;
        }

        .notification-badge {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-3px);
            }

            60% {
                transform: translateY(-1px);
            }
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
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationBtn" class="p-2 text-gray-600 hover:text-indigo-600 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <?php if($announcements->count() > 0): ?>
                            <span class="notification-badge absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center"><?php echo e($announcements->count()); ?></span>
                            <?php endif; ?>
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100"
                            ondblclick="window.location.href='<?php echo e(route('profile.settings')); ?>'">
                            <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium"><?php echo e(substr(Auth::user()->first_name, 0, 1)); ?><?php echo e(substr(Auth::user()->last_name, 0, 1)); ?></span>
                            </div>
                            <div class="text-left hidden sm:block">
                                <p class="text-sm font-medium text-gray-700"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e(ucfirst(Auth::user()->role)); ?></p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-500 uppercase tracking-wider">Quick Actions</p>
                            </div>
                            <a href="<?php echo e(route('profile.settings')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile Settings
                            </a>
                            <a href="<?php echo e(route('help')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-question-circle mr-2"></i>Help & Support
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
        <div class="flex flex-col h-full pt-6">
            <!-- Sidebar Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-medium"><?php echo e(substr(Auth::user()->first_name, 0, 1)); ?><?php echo e(substr(Auth::user()->last_name, 0, 1)); ?></span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></p>
                        <p class="text-xs text-gray-500">Student ID: <?php echo e(Auth::user()->user_id); ?></p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" class="nav-item active flex items-center px-4 py-3 text-sm font-medium rounded-lg bg-indigo-100 text-indigo-700">
                    <i class="fas fa-home mr-3 text-lg"></i>
                    Dashboard
                </a>

                <a href="<?php echo e(route('student.my-courses')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-book mr-3 text-lg"></i>
                    My Courses
                </a>

                <a href="<?php echo e(route('assignments.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-tasks mr-3 text-lg"></i>
                    Assignments
                </a>

                <a href="<?php echo e(route('exams.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-clipboard-check mr-3 text-lg"></i>
                    Exams
                </a>

                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-chart-bar mr-3 text-lg"></i>
                    Grades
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

                <a href="<?php echo e(route('courses.enrollment')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-plus-circle mr-3 text-lg"></i>
                    Enroll Course
                </a>

                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-download mr-3 text-lg"></i>
                    Resources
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
        <div class="pt-16">
            <div class="px-4 sm:px-6 lg:px-8 py-8">
                <!-- Welcome Section -->
                <div class="student-header" style="background: linear-gradient(90deg, #FFB43A 0%, #FAF6F0 33%, #6DD6F6 66%, #0099C6 100%); border-radius: 18px; padding: 6px 32px 10px 32px; margin-top: -38px; margin-bottom: 18px; min-height: unset;">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl font-bold mb-2">Welcome back, <?php echo e($user->first_name); ?>! 👋</h2>
                            <p class="text-white/90">You have <?php echo e($pendingAssignments); ?> assignment<?php echo e($pendingAssignments == 1 ? '' : 's'); ?> due this week and <?php echo e($upcomingExams); ?> upcoming exam<?php echo e($upcomingExams == 1 ? '' : 's'); ?>.</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="text-right">
                                <p class="text-white/80 text-sm">Current Semester</p>
                                <p class="text-xl font-semibold"><?php echo e(date('F Y')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Success/Error Messages -->
                <?php if(session('success')): ?>
                <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <div>
                            <h3 class="text-green-800 font-medium">Success!</h3>
                            <p class="text-green-700 text-sm"><?php echo e(session('success')); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <div>
                            <h3 class="text-red-800 font-medium">Error</h3>
                            <p class="text-red-700 text-sm"><?php echo e(session('error')); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Enrolled Courses</p>
                                <p class="text-2xl font-bold text-gray-800"><?php echo e($courses->count()); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 bg-orange-100 rounded-lg">
                                <i class="fas fa-tasks text-orange-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Pending Assignments</p>
                                <p class="text-2xl font-bold text-gray-800"><?php echo e($pendingAssignments); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-lg">
                                <i class="fas fa-chart-line text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Average Grade</p>
                                <p class="text-2xl font-bold text-gray-800"><?php echo e($averageGrade ? $averageGrade . '%' : 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-lg">
                                <i class="fas fa-clock text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Upcoming Exams</p>
                                <p class="text-2xl font-bold text-gray-800"><?php echo e($upcomingExams); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Dashboard Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- My Courses -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-800">My Courses</h3>
                                    <button class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">View All</button>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e(route('course.details', $course->id)); ?>" class="block">
                                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-book text-white"></i>
                                                </div>
                                                <div class="ml-4">
                                                    <h4 class="font-medium text-gray-800"><?php echo e($course->title); ?></h4>
                                                    <p class="text-sm text-gray-600"><?php echo e($course->code); ?> • <?php echo e($course->instructor->first_name ?? ''); ?> <?php echo e($course->instructor->last_name ?? ''); ?></p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <i class="fas fa-chevron-right text-gray-400"></i>
                                            </div>
                                        </div>
                                    </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-gray-500">You are not enrolled in any courses.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Assignments -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Upcoming Assignments</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="flex items-center justify-between p-4 border border-red-200 bg-red-50 rounded-lg mb-2">
                                        <div class="flex items-center">
                                            <div class="w-3 h-3 bg-red-500 rounded-full mr-4"></div>
                                            <div>
                                                <h4 class="font-medium text-gray-800"><?php echo e($assignment->title); ?></h4>
                                                <p class="text-sm text-gray-600"><?php echo e($assignment->course->title ?? ''); ?> • Due <?php echo e($assignment->due_date); ?></p>
                                            </div>
                                        </div>
                                        <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">
                                            Submit
                                        </button>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-gray-500">No upcoming assignments.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-8">
                        <!-- Recent Announcements -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-800">Recent Announcements</h3>
                                    <a href="<?php echo e(route('announcements.index')); ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View All</a>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e(route('announcements.show', $announcement->id)); ?>" class="block">
                                        <div class="border-l-4 border-indigo-500 pl-4 hover:bg-gray-50 rounded-r transition-colors cursor-pointer">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <h4 class="font-medium text-gray-800 text-sm"><?php echo e($announcement->title); ?></h4>
                                                    <p class="text-xs text-gray-600 mt-1"><?php echo e($announcement->course->title ?? 'General'); ?></p>
                                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($announcement->created_at->diffForHumans()); ?></p>
                                                    <?php if($announcement->content): ?>
                                                    <p class="text-xs text-gray-600 mt-2 line-clamp-2"><?php echo e(Str::limit($announcement->content, 100)); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-indigo-600 hover:text-indigo-800 text-xs ml-4">
                                                    <i class="fas fa-chevron-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-bullhorn text-gray-400 text-2xl mb-2"></i>
                                        <p class="text-gray-500 text-sm">No recent announcements.</p>
                                        <p class="text-gray-400 text-xs mt-1">Check back later for updates from your instructors.</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Exams -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Upcoming Exams</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="p-4 bg-gradient-to-r <?php echo e($exam['bg_from']); ?> <?php echo e($exam['bg_to']); ?> rounded-lg border <?php echo e($exam['border']); ?>">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-medium text-gray-800"><?php echo e($exam['title']); ?></h4>
                                            <span class="text-xs <?php echo e($exam['badge_bg']); ?> text-white px-2 py-1 rounded-full"><?php echo e($exam['badge']); ?></span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">Duration: <?php echo e($exam['duration']); ?> • <?php echo e($exam['type']); ?></p>
                                        <button class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 text-sm font-medium">
                                            Review Materials
                                        </button>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-gray-500">No upcoming exams.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Grades -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Recent Grades</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <?php $__empty_1 = true; $__currentLoopData = $grades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800"><?php echo e($grade['title']); ?></p>
                                            <p class="text-xs text-gray-600"><?php echo e($grade['course']); ?></p>
                                        </div>
                                        <span class="text-lg font-bold <?php echo e($grade['color']); ?>"><?php echo e($grade['score']); ?></span>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-gray-500">No recent grades.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        nav.classList.remove('active', 'bg-indigo-100', 'text-indigo-700');
                        nav.classList.add('text-gray-600');
                    });

                    // Add active class to clicked item (only for placeholder links)
                    this.classList.add('active', 'bg-indigo-100', 'text-indigo-700');
                    this.classList.remove('text-gray-600');
                }
                // For real URLs (like courses.enrollment), allow normal navigation - no preventDefault()

                // Close sidebar on mobile after selection (but keep it open on desktop)
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                }
            });
        });

        // Simulate real-time updates
        function updateDashboard() {
            // This would typically fetch data from your backend
            console.log('Dashboard updated at:', new Date().toLocaleTimeString());
        }

        // Update dashboard every 30 seconds
        setInterval(updateDashboard, 30000);

        // Course progress animation
        window.addEventListener('load', function() {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });
        });

        // Wait for DOM to load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, setting up notifications...');

            // Notification Popup Functionality
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationPopup = document.getElementById('notificationPopup');

            console.log('Notification button:', notificationBtn);
            console.log('Notification popup:', notificationPopup);

            if (notificationBtn && notificationPopup) {
                console.log('Both elements found, adding event listener...');

                notificationBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Notification button clicked!'); // Debug log

                    // Force show the popup
                    notificationPopup.style.display = 'block';
                    notificationPopup.style.visibility = 'visible';
                    notificationPopup.style.opacity = '1';
                    notificationPopup.style.transform = 'translateY(0)';

                    notificationPopup.classList.toggle('show');
                    console.log('Popup classes:', notificationPopup.classList.toString());
                });

                // Close notification popup when clicking outside
                document.addEventListener('click', function(e) {
                    if (!notificationPopup.contains(e.target) && !notificationBtn.contains(e.target)) {
                        notificationPopup.classList.remove('show');
                        notificationPopup.style.display = 'none';
                    }
                });
            } else {
                console.error('Notification elements not found');
                console.error('Button element:', notificationBtn);
                console.error('Popup element:', notificationPopup);
            }
        });

        // Mark notification as read
        function markAsRead(notificationId) {
            const notification = document.getElementById('notification-' + notificationId);
            if (notification) {
                notification.classList.remove('bg-blue-50');
                notification.classList.add('bg-gray-50');

                // Update notification count
                const badge = document.querySelector('.notification-badge');
                const currentCount = parseInt(badge.textContent) || 0;
                if (currentCount > 0) {
                    badge.textContent = currentCount - 1;
                    if (currentCount - 1 === 0) {
                        badge.style.display = 'none';
                    }
                }
            }
        }

        // Prevent back button after logout
        window.addEventListener('load', function() {
            if (typeof(history.pushState) === "function") {
                history.pushState("jibberish", null, null);
                window.addEventListener('popstate', function() {
                    history.pushState('newjibberish', null, null);
                });
            }
        });

        // Success message alert
        <?php if(session('success')): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var successMessage = <?php echo json_encode(session('success'), 15, 512) ?>;
            alert(successMessage);
        });
        <?php endif; ?>
    </script>

    <!-- Notification Popup -->
    <div id="notificationPopup" class="notification-popup" style="background: red !important; display: block; position: fixed; top: 5rem; right: 1rem; z-index: 9999;">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                <span class="text-xs bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full"><?php echo e($announcements->count()); ?> New</span>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="max-h-80 overflow-y-auto">
            <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <!-- Announcement Notification -->
            <div class="notification-item p-4 border-b border-gray-100 bg-blue-50">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullhorn text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900"><?php echo e($announcement->title); ?></p>
                        <p class="text-xs text-gray-600"><?php echo e($announcement->course->title ?? 'General'); ?></p>
                        <p class="text-xs text-gray-400 mt-1"><?php echo e($announcement->created_at->diffForHumans()); ?></p>
                    </div>
                    <a href="<?php echo e(route('announcements.show', $announcement->id)); ?>" class="text-xs text-indigo-600 hover:text-indigo-800">View</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="notification-item p-4 text-center">
                <div class="text-gray-500">
                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                    <p class="text-sm">No new notifications</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    </div>

    <!-- Footer -->
    <div class="p-3 border-t border-gray-200 bg-gray-50">
        <a href="<?php echo e(route('announcements.index')); ?>" class="w-full text-center text-sm text-indigo-600 hover:text-indigo-800 font-medium block">
            View All Announcements
        </a>
    </div>
    </div>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/dashboard/student.blade.php ENDPATH**/ ?>