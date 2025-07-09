<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment | Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .course-card {
            transition: all 0.3s ease;
        }
        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .enrollment-badge {
            animation: pulse 2s infinite;
        }
        
        .filter-tab {
            transition: all 0.3s ease;
        }
        .filter-tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal {
            backdrop-filter: blur(10px);
        }
        
        .seat-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .seat-available { background-color: #10b981; }
        .seat-limited { background-color: #f59e0b; }
        .seat-full { background-color: #ef4444; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('student.dashboard') }}" class="text-gray-600 hover:text-indigo-600 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Course Enrollment</h1>
                        <p class="text-xs text-gray-500">{{ $stats['currentSemester'] ?? 'Current Semester' }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        <p class="text-xs text-gray-500">ID: {{ Auth::user()->user_id ?? 'N/A' }}</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-medium">{{ strtoupper(substr(Auth::user()->first_name,0,1)) }}{{ strtoupper(substr(Auth::user()->last_name,0,1)) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- Enrollment Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100">Enrolled Courses</p>
                        <p class="text-3xl font-bold">{{ $stats['enrolledCourses'] ?? 0 }}</p>
                    </div>
                    <i class="fas fa-book-open text-3xl text-blue-200"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100">Total Credits</p>
                        <p class="text-3xl font-bold">{{ $stats['totalCredits'] ?? 0 }}</p>
                    </div>
                    <i class="fas fa-calculator text-3xl text-green-200"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100">Available Courses</p>
                        <p class="text-3xl font-bold">{{ $availableCourses->count() }}</p>
                    </div>
                    <i class="fas fa-list text-3xl text-purple-200"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100">Waitlisted</p>
                        <p class="text-3xl font-bold">{{ $stats['waitlisted'] ?? 0 }}</p>
                    </div>
                    <i class="fas fa-clock text-3xl text-orange-200"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 sticky top-24">
                    <!-- Search -->
                    <div class="p-6 border-b border-gray-200">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="searchInput" placeholder="Search courses..." 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-800 mb-4">Course Status</h3>
                        <div class="space-y-2">
                            <button onclick="filterCourses('all')" class="filter-tab active w-full text-left px-4 py-2 rounded-lg">
                                All Courses
                            </button>
                            <button onclick="filterCourses('available')" class="filter-tab w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                                Available
                            </button>
                            <button onclick="filterCourses('enrolled')" class="filter-tab w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                                Enrolled
                            </button>
                        </div>
                    </div>

                    <!-- Semester Filter -->
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-800 mb-4">Semester</h3>
                        <select id="semesterFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Semesters</option>
                            <option value="Spring 2025">Spring 2025</option>
                            <option value="Summer 2025">Summer 2025</option>
                            <option value="Fall 2025">Fall 2025</option>
                        </select>
                    </div>

                    <!-- Credit Filter -->
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-800 mb-4">Credits</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="credit-filter mr-2" value="1">
                                <span class="text-gray-700">1 Credit</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="credit-filter mr-2" value="2">
                                <span class="text-gray-700">2 Credits</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="credit-filter mr-2" value="3">
                                <span class="text-gray-700">3 Credits</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="credit-filter mr-2" value="4">
                                <span class="text-gray-700">4 Credits</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course List -->
            <div class="lg:col-span-3">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Available Courses</h2>
                    <div class="flex items-center space-x-4">
                        <select id="sortSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option>Sort by Name</option>
                            <option>Sort by Credits</option>
                            <option>Sort by Availability</option>
                        </select>
                    </div>
                </div>

                <!-- Course Cards -->
                <div id="courseContainer" class="space-y-6">
                    @forelse($availableCourses as $course)
                    <div class="course-card bg-white rounded-xl shadow-sm border border-gray-200 p-6" 
                         data-status="available" 
                         data-semester="{{ $course->semester }}" 
                         data-credits="{{ $course->credits }}">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <h3 class="text-xl font-semibold text-gray-800">{{ $course->title }}</h3>
                                    @php
                                        $seatsLeft = $course->capacity - ($course->enrolled_students ?? 0);
                                        $isEnrolled = $enrolledCourseIds->contains($course->id);
                                    @endphp
                                    
                                    @if($isEnrolled)
                                        <span class="ml-3 px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                            <i class="fas fa-check mr-1"></i>Enrolled
                                        </span>
                                    @elseif($seatsLeft > 10)
                                        <span class="ml-3 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                            <span class="seat-indicator seat-available"></span>Available
                                        </span>
                                    @elseif($seatsLeft > 0)
                                        <span class="ml-3 px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                            <span class="seat-indicator seat-limited"></span>Limited
                                        </span>
                                    @else
                                        <span class="ml-3 px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                            <span class="seat-indicator seat-full"></span>Full
                                        </span>
                                    @endif
                                </div>
                                <p class="text-gray-600 mb-2">{{ $course->code }} • {{ $course->credits }} Credits • {{ $course->instructor->first_name ?? 'Instructor' }} {{ $course->instructor->last_name ?? '' }}</p>
                                <p class="text-gray-500 text-sm">{{ $course->description ?? 'Course description not available.' }}</p>
                            </div>
                            <div class="text-right ml-6">
                                @if($isEnrolled)
                                    <div class="text-2xl font-bold text-blue-600">✓</div>
                                    <div class="text-xs text-gray-500">enrolled</div>
                                @else
                                    <div class="text-2xl font-bold text-indigo-600">{{ $seatsLeft }}</div>
                                    <div class="text-xs text-gray-500">seats left</div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm">
                            <div>
                                <span class="text-gray-500">Schedule:</span>
                                <p class="font-medium">{{ $course->schedule ?? 'TBD' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Room:</span>
                                <p class="font-medium">{{ $course->room ?? 'TBD' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Prerequisites:</span>
                                <p class="font-medium">{{ $course->prerequisites ?? 'None' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Capacity:</span>
                                <p class="font-medium">{{ $course->enrolled_students ?? 0 }}/{{ $course->capacity }}</p>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-4">
                                @if($isEnrolled)
                                    <a href="{{ route('course.details', $course->id) }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                        <i class="fas fa-info-circle mr-1"></i>View Course
                                    </a>
                                @else
                                    <button onclick="showCourseDetails('{{ $course->id }}')" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                        <i class="fas fa-info-circle mr-1"></i>Details
                                    </button>
                                @endif
                            </div>
                            @if($isEnrolled)
                                <button onclick="dropCourse('{{ $course->id }}')" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                                    <i class="fas fa-times mr-2"></i>Drop
                                </button>
                            @elseif($seatsLeft > 0)
                                <button onclick="enrollCourse('{{ $course->id }}')" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                                    <i class="fas fa-plus mr-2"></i>Enroll
                                </button>
                            @else
                                <button disabled class="px-6 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed">
                                    <i class="fas fa-ban mr-2"></i>Full
                                </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">No Courses Available</h3>
                        <p class="text-gray-600">No courses are currently available for enrollment.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Confirmation Modal -->
    <div id="enrollModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirm Enrollment</h3>
                <p id="enrollMessage" class="text-gray-600 mb-6"></p>
                <form id="enrollForm" method="POST" action="{{ route('courses.enroll') }}">
                    @csrf
                    <input type="hidden" id="courseIdInput" name="course_id" value="">
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeEnrollModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Confirm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Drop Course Modal -->
    <div id="dropModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 modal">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Drop Course</h3>
                <p id="dropMessage" class="text-gray-600 mb-6"></p>
                <form id="dropForm" method="POST" action="{{ route('courses.drop') }}">
                    @csrf
                    <input type="hidden" id="dropCourseIdInput" name="course_id" value="">
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeDropModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Drop Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // JavaScript for UI interactions only - all processing done in PHP
        
        // Filter functions
        function filterCourses(status) {
            const cards = document.querySelectorAll('.course-card');
            const tabs = document.querySelectorAll('.filter-tab');
            
            // Update active tab
            tabs.forEach(tab => {
                tab.classList.remove('active');
                tab.classList.add('text-gray-600', 'hover:bg-gray-100');
            });
            event.target.classList.add('active');
            event.target.classList.remove('text-gray-600', 'hover:bg-gray-100');
            
            // Filter cards
            cards.forEach(card => {
                const isEnrolled = card.querySelector('.fa-check') !== null;
                const isFull = card.querySelector('.seat-full') !== null;
                
                if (status === 'all') {
                    card.style.display = 'block';
                } else if (status === 'available' && !isEnrolled && !isFull) {
                    card.style.display = 'block';
                } else if (status === 'enrolled' && isEnrolled) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
                
                if (card.style.display === 'block') {
                    card.classList.add('fade-in');
                }
            });
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.course-card');
            
            cards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const code = card.querySelector('.text-gray-600').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || code.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Course actions
        function enrollCourse(courseId) {
            const courseCard = document.querySelector(`[data-status="available"]`);
            const courseTitle = courseCard.querySelector('h3').textContent;
            
            document.getElementById('enrollMessage').textContent = `Are you sure you want to enroll in ${courseTitle}?`;
            document.getElementById('courseIdInput').value = courseId;
            document.getElementById('enrollModal').classList.remove('hidden');
        }

        function dropCourse(courseId) {
            const courseTitle = event.target.closest('.course-card').querySelector('h3').textContent;
            
            document.getElementById('dropMessage').textContent = `Are you sure you want to drop ${courseTitle}?`;
            document.getElementById('dropCourseIdInput').value = courseId;
            document.getElementById('dropModal').classList.remove('hidden');
        }

        function showCourseDetails(courseId) {
            // This would show course details - can be implemented later
            alert('Course details feature coming soon!');
        }

        function closeEnrollModal() {
            document.getElementById('enrollModal').classList.add('hidden');
        }

        function closeDropModal() {
            document.getElementById('dropModal').classList.add('hidden');
        }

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
    </script>
</body>
</html>
