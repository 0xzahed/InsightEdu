<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>InsightEdu - Instructor Dashboard</title>
    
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
            display: none;
            transition: all 0.3s ease;
        }

        .notification-popup.show {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            display: block;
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
                        <span class="ml-2 text-sm bg-purple-100 text-purple-700 px-2 py-1 rounded-full">Instructor</span>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationBtn" class="p-2 text-gray-600 hover:text-indigo-600 relative" onclick="toggleNotificationPopup()">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-badge absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100"
                            ondblclick="window.location.href='<?php echo e(route('profile.settings')); ?>'">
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
                            <a href="<?php echo e(route('logout')); ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden">
                                <?php echo csrf_field(); ?>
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
                        <p class="text-xs text-gray-500"><?php echo e(Auth::user()->department ?? 'Computer Science Dept.'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" class="nav-item active flex items-center px-4 py-3 text-sm font-medium rounded-lg bg-purple-100 text-purple-700">
                    <i class="fas fa-home mr-3 text-lg"></i>
                    Dashboard
                </a>

                <a href="<?php echo e(route('courses.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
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

                <a href="<?php echo e(route('courses.index')); ?>" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-plus-circle mr-3 text-lg"></i>
                    Create Course
                </a>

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
    <div class="main-content lg:ml-64 pt-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Welcome Section -->
            <div class="gradient-bg rounded-2xl p-8 mb-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">Good morning, <?php echo e(Auth::user()->first_name); ?>! 👨‍🏫</h2>
                        <p class="text-white/90">You have <?php echo e($pendingAssignments); ?> assignments to grade and <?php echo e($todaysClasses); ?> classes scheduled today.</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="text-right">
                            <p class="text-white/80 text-sm">Current Semester</p>
                            <p class="text-xl font-semibold"><?php echo e($currentSemester); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-chalkboard-teacher text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Active Courses</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo e($activeCourses); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Students</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo e($totalStudents); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <i class="fas fa-clipboard-check text-orange-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Pending Grades</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo e($pendingAssignments); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Today's Classes</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo e($todaysClasses); ?></p>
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
                                <button class="text-purple-600 hover:text-purple-700 text-sm font-medium">Manage All</button>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 <?php echo e($course['color']); ?> rounded-lg flex items-center justify-center">
                                            <i class="<?php echo e($course['icon']); ?> text-white"></i>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="font-medium text-gray-800"><?php echo e($course['title']); ?></h4>
                                            <p class="text-sm text-gray-600"><?php echo e($course['code']); ?> • <?php echo e($course['students']); ?> Students</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm bg-green-100 text-green-700 px-2 py-1 rounded-full">Active</span>
                                        <p class="text-xs text-gray-500 mt-1">Next: <?php echo e($course['next']); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Assignments to Grade -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Assignments to Grade</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-4 border <?php echo e($assignment['border']); ?> <?php echo e($assignment['bg']); ?> rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 <?php echo e($assignment['dot']); ?> rounded-full mr-4"></div>
                                        <div>
                                            <h4 class="font-medium text-gray-800"><?php echo e($assignment['title']); ?></h4>
                                            <p class="text-sm text-gray-600"><?php echo e($assignment['course']); ?> • <?php echo e($assignment['pending']); ?> submissions pending</p>
                                        </div>
                                    </div>
                                    <button class="px-4 py-2 <?php echo e($assignment['btn']); ?> text-white rounded-lg hover:opacity-90 text-sm font-medium">
                                        Grade Now
                                    </button>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Today's Schedule -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Today's Schedule</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <?php $__empty_1 = true; $__currentLoopData = $schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex items-center p-3 <?php echo e($item['bg']); ?> rounded-lg border-l-4 <?php echo e($item['border']); ?>">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-800 text-sm"><?php echo e($item['title']); ?></h4>
                                        <p class="text-xs text-gray-600"><?php echo e($item['room']); ?> • <?php echo e($item['time']); ?></p>
                                    </div>
                                    <span class="text-xs <?php echo e($item['badge_bg']); ?> text-white px-2 py-1 rounded-full"><?php echo e($item['badge']); ?></span>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-gray-500">No classes scheduled today.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Student Activity -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 <?php echo e($activity['bg']); ?> rounded-full flex items-center justify-center">
                                        <i class="<?php echo e($activity['icon']); ?> <?php echo e($activity['icon_color']); ?> text-xs"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800"><?php echo e($activity['desc']); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($activity['time']); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-gray-500">No recent activity.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-3">
                                <?php $__currentLoopData = $quickActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($action['label'] === 'Create Assignment'): ?>
                                <a href="<?php echo e(route('assignments.create')); ?>" class="p-3 <?php echo e($action['bg']); ?> hover:<?php echo e($action['hover']); ?> rounded-lg text-center transition-colors block">
                                    <i class="<?php echo e($action['icon']); ?> <?php echo e($action['icon_color']); ?> text-lg mb-2"></i>
                                    <p class="text-xs <?php echo e($action['text_color']); ?> font-medium"><?php echo e($action['label']); ?></p>
                                </a>
                                <?php elseif($action['label'] === 'Manage Courses'): ?>
                                <a href="<?php echo e(route('courses.index')); ?>" class="p-3 <?php echo e($action['bg']); ?> hover:<?php echo e($action['hover']); ?> rounded-lg text-center transition-colors block">
                                    <i class="<?php echo e($action['icon']); ?> <?php echo e($action['icon_color']); ?> text-lg mb-2"></i>
                                    <p class="text-xs <?php echo e($action['text_color']); ?> font-medium"><?php echo e($action['label']); ?></p>
                                </a>
                                <?php else: ?>
                                <button class="p-3 <?php echo e($action['bg']); ?> hover:<?php echo e($action['hover']); ?> rounded-lg text-center transition-colors">
                                    <i class="<?php echo e($action['icon']); ?> <?php echo e($action['icon_color']); ?> text-lg mb-2"></i>
                                    <p class="text-xs <?php echo e($action['text_color']); ?> font-medium"><?php echo e($action['label']); ?></p>
                                </button>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                // Only prevent default for placeholder links (href="#")
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }

                // Remove active class from all items
                navItems.forEach(nav => {
                    nav.classList.remove('active', 'bg-purple-100', 'text-purple-700');
                    nav.classList.add('text-gray-600');
                });

                // Add active class to clicked item (only for placeholder links)
                if (this.getAttribute('href') === '#') {
                    this.classList.add('active', 'bg-purple-100', 'text-purple-700');
                    this.classList.remove('text-gray-600');
                }

                // Close sidebar on mobile after selection (but keep it open on desktop)
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                }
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

        // Simple notification toggle function
        function toggleNotificationPopup() {
            console.log('toggleNotificationPopup called');
            const popup = document.getElementById('notificationPopup');
            if (popup) {
                console.log('Popup found, current classes:', popup.classList.toString());

                if (popup.classList.contains('show')) {
                    popup.classList.remove('show');
                    console.log('Hiding popup');
                } else {
                    popup.classList.add('show');
                    console.log('Showing popup');
                }

                console.log('Popup classes after toggle:', popup.classList.toString());
            } else {
                console.error('Popup not found');
            }
        }

        // Close popup when clicking outside
        document.addEventListener('click', function(e) {
            const popup = document.getElementById('notificationPopup');
            const button = document.getElementById('notificationBtn');

            if (popup && button && !popup.contains(e.target) && !button.contains(e.target)) {
                popup.classList.remove('show');
            }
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
    </script>

    <!-- Notification Popup -->
    <div id="notificationPopup" class="notification-popup">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                <span class="text-xs bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full">3 New</span>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="max-h-80 overflow-y-auto">
            <!-- New Assignment Submission -->
            <div id="notification-1" class="notification-item p-4 border-b border-gray-100 bg-blue-50">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-file-upload text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">New Assignment Submission</p>
                        <p class="text-xs text-gray-600">John Doe submitted "Laravel Project"</p>
                        <p class="text-xs text-gray-400 mt-1">2 minutes ago</p>
                    </div>
                    <button onclick="markAsRead(1)" class="text-xs text-indigo-600 hover:text-indigo-800">Mark Read</button>
                </div>
            </div>

            <!-- Course Enrollment -->
            <div id="notification-2" class="notification-item p-4 border-b border-gray-100 bg-blue-50">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-plus text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">New Student Enrollment</p>
                        <p class="text-xs text-gray-600">Sarah Smith enrolled in "Web Development"</p>
                        <p class="text-xs text-gray-400 mt-1">15 minutes ago</p>
                    </div>
                    <button onclick="markAsRead(2)" class="text-xs text-indigo-600 hover:text-indigo-800">Mark Read</button>
                </div>
            </div>

            <!-- Exam Completion -->
            <div id="notification-3" class="notification-item p-4 border-b border-gray-100 bg-blue-50">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clipboard-check text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Exam Completed</p>
                        <p class="text-xs text-gray-600">Mike Johnson completed "Midterm Exam"</p>
                        <p class="text-xs text-gray-400 mt-1">1 hour ago</p>
                    </div>
                    <button onclick="markAsRead(3)" class="text-xs text-indigo-600 hover:text-indigo-800">Mark Read</button>
                </div>
            </div>

            <!-- Older notifications -->
            <div class="notification-item p-4 border-b border-gray-100">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comments text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">New Comment</p>
                        <p class="text-xs text-gray-600">Student asked a question about Assignment 3</p>
                        <p class="text-xs text-gray-400 mt-1">3 hours ago</p>
                    </div>
                </div>
            </div>

            <div class="notification-item p-4">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Assignment Due Soon</p>
                        <p class="text-xs text-gray-600">"React Project" deadline is tomorrow</p>
                        <p class="text-xs text-gray-400 mt-1">6 hours ago</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-3 border-t border-gray-200 bg-gray-50">
            <button class="w-full text-center text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                View All Notifications
            </button>
        </div>
    </div>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/dashboard/instructor.blade.php ENDPATH**/ ?>