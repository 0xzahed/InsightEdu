<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InsightEdu - Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .progress-bar { transition: width 0.5s ease; }
        .notification-dot { animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Adjust layout for sidebar and main content */
        .main-content {
            margin-left: 16rem; /* Adjust margin to align with sidebar width */
            padding-top: 4rem; /* Ensure content starts below the fixed header */
            background-color: #f9fafb; /* Add a background color for better visibility */
            min-height: calc(100vh - 4rem); /* Ensure it covers the viewport height minus header */
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0; /* Reset margin for smaller screens */
            }
        }

        .sidebar {
            position: fixed; /* Ensure the sidebar stays fixed */
            top: 4rem; /* Align below the header */
            left: 0;
            width: 16rem; /* Sidebar width */
            height: calc(100vh - 4rem); /* Sidebar height minus header */
            background-color: #ffffff; /* Sidebar background color */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Add shadow for better visibility */
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: absolute; /* Change position for smaller screens */
                transform: translateX(-100%); /* Hide sidebar by default */
                transition: transform 0.3s ease-in-out; /* Smooth transition */
            }

            .sidebar.open {
                transform: translateX(0); /* Show sidebar when open */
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
                        <button class="p-2 text-gray-600 hover:text-indigo-600 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-dot absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</span>
                            </div>
                            <div class="text-left hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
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
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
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
    <div id="sidebar" class="sidebar">
        <div class="flex flex-col h-full pt-6">
            <!-- Sidebar Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-medium">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        <p class="text-xs text-gray-500">Student ID: {{ Auth::user()->user_id }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" class="nav-item active flex items-center px-4 py-3 text-sm font-medium rounded-lg bg-indigo-100 text-indigo-700">
                    <i class="fas fa-home mr-3 text-lg"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('courses.enrollment') }}" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-book mr-3 text-lg"></i>
                    My Courses
                </a>
                
                <a href="{{ route('assignments.index') }}" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-tasks mr-3 text-lg"></i>
                    Assignments
                </a>
                
                <a href="{{ route('exams.index') }}" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-clipboard-check mr-3 text-lg"></i>
                    Exams
                </a>
                
                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-chart-bar mr-3 text-lg"></i>
                    Grades
                </a>
                
                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-bullhorn mr-3 text-lg"></i>
                    Announcements
                </a>
                
                <a href="#" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                    <i class="fas fa-calendar-alt mr-3 text-lg"></i>
                    Schedule
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-4"></div>
                
                <a href="{{ route('courses.enrollment') }}" class="nav-item flex items-center px-4 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900">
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
                            <h2 class="text-3xl font-bold mb-2">Welcome back, {{ $user->first_name }}! 👋</h2>
                            <p class="text-white/90">You have {{ $pendingAssignments }} assignment{{ $pendingAssignments == 1 ? '' : 's' }} due this week and {{ $upcomingExams }} upcoming exam{{ $upcomingExams == 1 ? '' : 's' }}.</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="text-right">
                                <p class="text-white/80 text-sm">Current Semester</p>
                                <p class="text-xl font-semibold">{{ date('F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Enrolled Courses</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $courses->count() }}</p>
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
                                <p class="text-2xl font-bold text-gray-800">{{ $pendingAssignments }}</p>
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
                                <p class="text-2xl font-bold text-gray-800">{{ $averageGrade ? $averageGrade . '%' : 'N/A' }}</p>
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
                                <p class="text-2xl font-bold text-gray-800">{{ $upcomingExams }}</p>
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
                                @forelse($courses as $course)
                                <a href="{{ route('course.details', $course->id) }}" class="block">
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-book text-white"></i>
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="font-medium text-gray-800">{{ $course->title }}</h4>
                                                <p class="text-sm text-gray-600">{{ $course->code }} • {{ $course->instructor->first_name ?? '' }} {{ $course->instructor->last_name ?? '' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <i class="fas fa-chevron-right text-gray-400"></i>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <div class="text-gray-500">You are not enrolled in any courses.</div>
                                @endforelse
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
                                @forelse($assignments as $assignment)
                                <div class="flex items-center justify-between p-4 border border-red-200 bg-red-50 rounded-lg mb-2">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-red-500 rounded-full mr-4"></div>
                                        <div>
                                            <h4 class="font-medium text-gray-800">{{ $assignment->title }}</h4>
                                            <p class="text-sm text-gray-600">{{ $assignment->course->name ?? '' }} • Due {{ $assignment->due_date }}</p>
                                        </div>
                                    </div>
                                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">
                                        Submit
                                    </button>
                                </div>
                                @empty
                                <div class="text-gray-500">No upcoming assignments.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Recent Announcements -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Announcements</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @forelse($announcements as $announcement)
                                    <div class="{{ $announcement['border'] }} border-l-4 pl-4">
                                        <h4 class="font-medium text-gray-800 text-sm">{{ $announcement['title'] }}</h4>
                                        <p class="text-xs text-gray-600 mt-1">{{ $announcement['course'] }}</p>
                                        <p class="text-xs text-gray-500 mt-2">{{ $announcement['time'] }}</p>
                                    </div>
                                @empty
                                    <div class="text-gray-500">No recent announcements.</div>
                                @endforelse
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
                                @forelse($exams as $exam)
                                    <div class="p-4 bg-gradient-to-r {{ $exam['bg_from'] }} {{ $exam['bg_to'] }} rounded-lg border {{ $exam['border'] }}">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-medium text-gray-800">{{ $exam['title'] }}</h4>
                                            <span class="text-xs {{ $exam['badge_bg'] }} text-white px-2 py-1 rounded-full">{{ $exam['badge'] }}</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">Duration: {{ $exam['duration'] }} • {{ $exam['type'] }}</p>
                                        <button class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 text-sm font-medium">
                                            Review Materials
                                        </button>
                                    </div>
                                @empty
                                    <div class="text-gray-500">No upcoming exams.</div>
                                @endforelse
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
                                @forelse($grades as $grade)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">{{ $grade['title'] }}</p>
                                            <p class="text-xs text-gray-600">{{ $grade['course'] }}</p>
                                        </div>
                                        <span class="text-lg font-bold {{ $grade['color'] }}">{{ $grade['score'] }}</span>
                                    </div>
                                @empty
                                    <div class="text-gray-500">No recent grades.</div>
                                @endforelse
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
                
                // Close sidebar on mobile after selection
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
    </script>
</body>
</html>
