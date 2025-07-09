<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $course->title }} - Instructor Dashboard - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .progress-bar { transition: width 0.5s ease; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-button.active { 
            background-color: #3B82F6; 
            color: white; 
            border-color: #3B82F6; 
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Back Button & Logo -->
                <div class="flex items-center">
                    <a href="{{ route('courses.index') }}" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div class="flex items-center">
                        <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="p-2 text-gray-600 hover:text-indigo-600 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                        </button>
                    </div>
                    <div class="flex items-center space-x-3 p-2 rounded-lg">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</span>
                        </div>
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-medium text-gray-700">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Course Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="relative overflow-hidden">
                <!-- Course Banner -->
                <div class="h-48 bg-gradient-to-r from-green-600 to-blue-600"></div>
                
                <!-- Course Info -->
                <div class="p-8">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <div class="w-16 h-16 bg-white rounded-xl shadow-lg flex items-center justify-center -mt-16 mr-6">
                                    <i class="fas fa-chalkboard-teacher text-2xl text-green-600"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <h1 class="text-3xl font-bold text-gray-900">{{ $course->title }}</h1>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-user-tie mr-1"></i>Instructor
                                        </span>
                                    </div>
                                    <p class="text-lg text-gray-600">{{ $course->code }} • {{ $course->credits }} Credits</p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div class="flex items-center">
                                    <i class="fas fa-users text-green-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm text-gray-500">Enrolled Students</p>
                                        <p class="font-medium">{{ $totalEnrolled }} students</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar text-green-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm text-gray-500">Schedule</p>
                                        <p class="font-medium">{{ $scheduleInfo['days'] }} • {{ $scheduleInfo['time'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-green-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm text-gray-500">Location</p>
                                        <p class="font-medium">{{ $scheduleInfo['room'] }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($course->description)
                            <div class="mb-6">
                                <h3 class="font-semibold text-gray-900 mb-2">Course Description</h3>
                                <p class="text-gray-700">{{ $course->description }}</p>
                            </div>
                            @endif

                            @if($course->prerequisites)
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Prerequisites</h3>
                                <p class="text-gray-700">{{ $course->prerequisites }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Stats Card -->
                        <div class="lg:w-80 mt-6 lg:mt-0">
                            <div class="bg-gray-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-4">Course Statistics</h3>
                                <div class="mb-4">
                                    <div class="flex justify-between text-sm mb-2">
                                        <span class="text-gray-600">Course Completion</span>
                                        <span class="font-medium">{{ $completionRate }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-green-600 h-3 rounded-full progress-bar" style="width: {{ $completionRate }}%"></div>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Total Students</span>
                                        <span class="text-sm font-medium">{{ $totalEnrolled }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Assignments</span>
                                        <span class="text-sm font-medium">{{ $assignments->count() }}</span>
                                    </div>
                                    @if($averageGrade)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Class Average</span>
                                        <span class="text-sm font-medium">{{ $averageGrade }}%</span>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="mt-6 space-y-2">
                                    <button class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-edit mr-2"></i>Edit Course
                                    </button>
                                    <button class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-plus mr-2"></i>Add Assignment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm active" data-tab="overview">
                        <i class="fas fa-home mr-2"></i>Overview
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="students">
                        <i class="fas fa-users mr-2"></i>Students ({{ $totalEnrolled }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="assignments">
                        <i class="fas fa-tasks mr-2"></i>Assignments ({{ $assignments->count() }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="materials">
                        <i class="fas fa-file-alt mr-2"></i>Materials
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="analytics">
                        <i class="fas fa-chart-bar mr-2"></i>Analytics
                    </button>
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div class="tab-content active" id="overview">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Course Activity -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="space-y-4">
                                @forelse($activities as $activity)
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="{{ $activity->icon ?? 'fas fa-check' }} text-{{ $activity->color ?? 'green' }}-600 text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $activity->description }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity->created_at->format('M j, Y g:i A') }}</p>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-clock text-4xl text-gray-300 mb-4"></i>
                                    <p>No recent activity.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <button class="p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors text-left">
                                    <i class="fas fa-plus text-blue-600 text-xl mb-2"></i>
                                    <p class="font-medium text-gray-900">Add Assignment</p>
                                    <p class="text-sm text-gray-600">Create new assignment</p>
                                </button>
                                <button class="p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors text-left">
                                    <i class="fas fa-bullhorn text-green-600 text-xl mb-2"></i>
                                    <p class="font-medium text-gray-900">Make Announcement</p>
                                    <p class="text-sm text-gray-600">Notify students</p>
                                </button>
                                <button class="p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors text-left">
                                    <i class="fas fa-file-upload text-purple-600 text-xl mb-2"></i>
                                    <p class="font-medium text-gray-900">Upload Material</p>
                                    <p class="text-sm text-gray-600">Add course resources</p>
                                </button>
                                <button class="p-4 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100 transition-colors text-left">
                                    <i class="fas fa-chart-line text-orange-600 text-xl mb-2"></i>
                                    <p class="font-medium text-gray-900">View Analytics</p>
                                    <p class="text-sm text-gray-600">Course performance</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Tab -->
                <div class="tab-content" id="students">
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Enrolled Students ({{ $totalEnrolled }})</h3>
                            <div class="flex items-center space-x-3">
                                <input type="text" id="studentSearch" placeholder="Search students..." 
                                       class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                                    <i class="fas fa-download mr-2"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="studentsGrid">
                        @forelse($enrolledStudents as $student)
                        <div class="student-card bg-white border border-gray-200 rounded-lg p-6 card-hover" 
                             data-student-name="{{ strtolower($student->first_name . ' ' . $student->last_name) }}"
                             data-student-id="{{ strtolower($student->user_id) }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center flex-1">
                                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-white font-semibold text-lg">
                                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $student->user_id }}</p>
                                        <p class="text-xs text-gray-400">Enrolled: {{ \Carbon\Carbon::parse($student->pivot->created_at)->format('M j, Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col space-y-2">
                                    <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors" title="Send Message">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors remove-student-btn" 
                                            title="Remove Student" data-student-id="{{ $student->id }}"
                                            data-student-name="{{ $student->first_name }} {{ $student->last_name }}">
                                        <i class="fas fa-user-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No students enrolled yet.</p>
                            <p class="text-sm">Students will appear here when they enroll in your course.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div class="tab-content" id="assignments">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Course Assignments</h3>
                            <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Create Assignment
                            </button>
                        </div>
                        
                        @forelse($assignments as $assignment)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 card-hover">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $assignment->title }}</h4>
                                    @if($assignment->description)
                                    <p class="text-gray-600 mb-3">{{ $assignment->description }}</p>
                                    @endif
                                    <div class="flex items-center space-x-6 text-sm text-gray-500">
                                        <span><i class="fas fa-calendar mr-1"></i>Due: {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M j, Y g:i A') : 'No due date' }}</span>
                                        @if($assignment->points)
                                        <span><i class="fas fa-star mr-1"></i>{{ $assignment->points }} points</span>
                                        @endif
                                        <span><i class="fas fa-users mr-1"></i>{{ rand(0, $totalEnrolled) }} submissions</span>
                                    </div>
                                </div>
                                <div class="ml-6 flex space-x-2">
                                    <button class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </button>
                                    <button class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-sm">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 text-gray-500">
                            <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No assignments created yet.</p>
                            <p class="text-sm">Create your first assignment to get started.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Materials Tab -->
                <div class="tab-content" id="materials">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Course Materials</h3>
                            <button id="uploadMaterialBtn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-upload mr-2"></i>Upload Material
                            </button>
                        </div>
                        
                        <!-- Materials List -->
                        <div id="materialsList">
                            @forelse($course->materials as $material)
                            <div class="material-item bg-white border border-gray-200 rounded-lg p-6 card-hover" data-material-id="{{ $material->id }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                                            @if(str_contains($material->file_type, 'pdf'))
                                                <i class="fas fa-file-pdf text-red-600"></i>
                                            @elseif(str_contains($material->file_type, 'image'))
                                                <i class="fas fa-file-image text-green-600"></i>
                                            @elseif(str_contains($material->file_type, 'video'))
                                                <i class="fas fa-file-video text-purple-600"></i>
                                            @else
                                                <i class="fas fa-file text-gray-600"></i>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">{{ $material->title }}</h4>
                                            <p class="text-sm text-gray-500">
                                                {{ $material->file_type }} • {{ $material->formatted_size }}
                                                @if($material->storage_type === 'google_drive')
                                                    • <span class="text-blue-600"><i class="fas fa-cloud mr-1"></i>Google Drive</span>
                                                @else
                                                    • <span class="text-gray-600"><i class="fas fa-hdd mr-1"></i>Local</span>
                                                @endif
                                            </p>
                                            @if($material->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $material->description }}</p>
                                            @endif
                                            <p class="text-xs text-gray-400 mt-1">Uploaded: {{ $material->created_at->format('M j, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ $material->download_url }}" target="_blank" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                            <i class="fas fa-download mr-1"></i>Download
                                        </a>
                                        <button class="delete-material-btn px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm"
                                                data-material-id="{{ $material->id }}" data-material-title="{{ $material->title }}">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div id="noMaterialsMessage" class="text-center py-12 text-gray-500">
                                <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                                <p class="text-lg">No course materials yet.</p>
                                <p class="text-sm">Upload materials for your students to access.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div class="tab-content" id="analytics">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Course Statistics -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Statistics</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total Enrollments</span>
                                    <span class="font-semibold text-2xl text-blue-600">{{ $totalEnrolled }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Average Grade</span>
                                    <span class="font-semibold text-2xl text-green-600">{{ $averageGrade }}%</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Completion Rate</span>
                                    <span class="font-semibold text-2xl text-purple-600">{{ $completionRate }}%</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Active Assignments</span>
                                    <span class="font-semibold text-2xl text-orange-600">{{ $assignments->count() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Performance Chart Placeholder -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Performance</h3>
                            <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center">
                                <div class="text-center text-gray-500">
                                    <i class="fas fa-chart-line text-4xl mb-4"></i>
                                    <p>Performance charts will be displayed here</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');

                    // Remove active class from all tabs and contents
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active');
                        btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                        btn.classList.remove('border-blue-500', 'text-blue-600');
                    });

                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });

                    // Add active class to clicked tab and corresponding content
                    button.classList.add('active');
                    button.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                    button.classList.add('border-blue-500', 'text-blue-600');
                    
                    document.getElementById(targetTab).classList.add('active');
                });
            });

            // Student search functionality
            const searchInput = document.getElementById('studentSearch');
            const studentCards = document.querySelectorAll('.student-card');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    
                    studentCards.forEach(card => {
                        const studentName = card.getAttribute('data-student-name');
                        const studentId = card.getAttribute('data-student-id');
                        
                        if (studentName.includes(searchTerm) || studentId.includes(searchTerm)) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }

            // Remove student functionality
            const removeButtons = document.querySelectorAll('.remove-student-btn');
            removeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = this.getAttribute('data-student-id');
                    const studentName = this.getAttribute('data-student-name');
                    
                    if (confirm(`Are you sure you want to remove ${studentName} from this course?`)) {
                        // AJAX call to remove student
                        fetch(`/courses/{{ $course->id }}/students/${studentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Remove the card from the DOM
                                this.closest('.student-card').remove();
                                
                                // Update the student count
                                const currentCount = {{ $totalEnrolled }};
                                const newCount = currentCount - 1;
                                document.querySelectorAll('.student-count').forEach(el => {
                                    el.textContent = newCount;
                                });
                                
                                alert('Student removed successfully!');
                            } else {
                                alert('Error removing student: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while removing the student.');
                        });
                    }
                });
            });

            // Material Upload functionality
            const uploadBtn = document.getElementById('uploadMaterialBtn');
            const uploadModal = document.getElementById('uploadModal');
            const closeModalBtn = document.getElementById('closeUploadModal');
            const uploadForm = document.getElementById('uploadForm');

            if (uploadBtn) {
                uploadBtn.addEventListener('click', () => {
                    uploadModal.classList.remove('hidden');
                });
            }

            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', () => {
                    uploadModal.classList.add('hidden');
                    uploadForm.reset();
                });
            }

            // Handle form submission
            if (uploadForm) {
                uploadForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    
                    const formData = new FormData(uploadForm);
                    const submitBtn = uploadForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
                    submitBtn.disabled = true;

                    try {
                        const response = await fetch(`/courses/{{ $course->id }}/materials/upload`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            body: formData
                        });

                        const result = await response.json();

                        if (result.success) {
                            uploadModal.classList.add('hidden');
                            uploadForm.reset();
                            location.reload(); // Reload to show new material
                        } else {
                            alert('Upload failed: ' + result.message);
                        }
                    } catch (error) {
                        console.error('Upload error:', error);
                        alert('Upload failed. Please try again.');
                    } finally {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                });
            }

            // Delete material functionality
            document.addEventListener('click', async (e) => {
                if (e.target.closest('.delete-material-btn')) {
                    const btn = e.target.closest('.delete-material-btn');
                    const materialId = btn.getAttribute('data-material-id');
                    const materialTitle = btn.getAttribute('data-material-title');

                    if (confirm(`Are you sure you want to delete "${materialTitle}"?`)) {
                        try {
                            const response = await fetch(`/materials/${materialId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Content-Type': 'application/json',
                                },
                            });

                            const result = await response.json();

                            if (result.success) {
                                btn.closest('.material-item').remove();
                                alert('Material deleted successfully!');
                                
                                // Show no materials message if all deleted
                                if (document.querySelectorAll('.material-item').length === 0) {
                                    document.getElementById('materialsList').innerHTML = `
                                        <div id="noMaterialsMessage" class="text-center py-12 text-gray-500">
                                            <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                                            <p class="text-lg">No course materials yet.</p>
                                            <p class="text-sm">Upload materials for your students to access.</p>
                                        </div>
                                    `;
                                }
                            } else {
                                alert('Error deleting material: ' + result.message);
                            }
                        } catch (error) {
                            console.error('Delete error:', error);
                            alert('An error occurred while deleting the material.');
                        }
                    }
                }
            });
        });
    </script>

    <!-- Upload Material Modal -->
    <div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md m-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Upload Course Material</h3>
                <button id="closeUploadModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" id="title" name="title" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="Enter material title">
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                  placeholder="Optional description"></textarea>
                    </div>
                    
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File *</label>
                        <input type="file" id="file" name="file" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.mp4,.mp3,.zip,.rar">
                        <p class="text-xs text-gray-500 mt-1">Max file size: 100MB</p>
                    </div>
                    
                    <div>
                        <label for="storage_type" class="block text-sm font-medium text-gray-700 mb-1">Storage Type *</label>
                        <select id="storage_type" name="storage_type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="local">Local Storage</option>
                            <option value="google_drive">Google Drive</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" id="is_public" name="is_public" value="1"
                                   class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Make publicly accessible</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" id="cancelUpload" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-upload mr-2"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
