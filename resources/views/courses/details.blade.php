<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $course->title }} - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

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
                    @if(Auth::user()->role === 'instructor')
                    <a href="{{ route('courses.manage') }}" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    @else
                    <a href="{{ route('student.my-courses') }}" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    @endif
                    <div class="flex items-center">
                        <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                        <h1 class="text-xl font-bold text-gray-800">InsightEdu</h1>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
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
        <!-- Flash Messages -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex">
                <i class="fas fa-check-circle text-green-600 mr-3 mt-0.5"></i>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex">
                <i class="fas fa-check-circle text-green-600 mr-3 mt-0.5"></i>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex">
                <i class="fas fa-exclamation-circle text-red-600 mr-3 mt-0.5"></i>
                <p class="text-red-800">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        <!-- Course Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <!-- Course Banner -->
            <div class="h-48 bg-gradient-to-r from-blue-600 to-purple-600 rounded-t-xl"></div>

            <!-- Course Info -->
            <div class="p-8">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-white rounded-xl shadow-lg flex items-center justify-center -mt-16 mr-6">
                                <i class="fas fa-book text-2xl text-blue-600"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $course->title }}</h1>
                                <p class="text-lg text-gray-600">{{ $course->code }} • {{ $course->credits }} Credits</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-user-tie text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Instructor</p>
                                    <p class="font-medium">{{ $course->instructor->first_name ?? 'TBD' }} {{ $course->instructor->last_name ?? '' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Schedule</p>
                                    <p class="font-medium">{{ $scheduleInfo['days'] ?? 'TBD' }} • {{ $scheduleInfo['time'] ?? 'TBD' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-blue-600 mr-3"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Location</p>
                                    <p class="font-medium">{{ $scheduleInfo['room'] ?? 'TBD' }}</p>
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
                        <div class="mb-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Prerequisites</h3>
                            <p class="text-gray-700">{{ $course->prerequisites }}</p>
                        </div>
                        @endif

                        <!-- Instructor Management Actions -->
                        @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('courses.edit', $course->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-edit mr-2"></i>Edit Course
                            </a>
                            <a href="{{ route('gradebook.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-chart-line mr-2"></i>Gradebook
                            </a>
                            <a href="{{ route('assignments.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Add Assignment
                            </a>
                            <a href="{{ route('announcements.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                                <i class="fas fa-bullhorn mr-2"></i>Announcement
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Course Info Card -->
                    @if(Auth::user()->role === 'student')
                    <div class="lg:w-80 mt-6 lg:mt-0 lg:ml-8">
                        <div class="bg-blue-50 rounded-xl p-6">
                            <h3 class="font-semibold text-blue-900 mb-4">Course Info</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-blue-700">Total Assignments</span>
                                    <span class="text-sm font-medium text-blue-900">{{ $assignments->count() ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-blue-700">Total Students</span>
                                    <span class="text-sm font-medium text-blue-900">{{ $totalEnrolled ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-blue-700">Course Code</span>
                                    <span class="text-sm font-medium text-blue-900">{{ $course->code }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Progress Card for Instructor -->
                    <div class="lg:w-80 mt-6 lg:mt-0 lg:ml-8">
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Course Progress</h3>
                            <div class="mb-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-gray-600">Overall Progress</span>
                                    <span class="font-medium">{{ $progressPercentage ?? 0 }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-blue-600 h-3 rounded-full" style="width: {{ $progressPercentage ?? 0 }}%"></div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Assignments</span>
                                    <span class="text-sm font-medium">{{ $assignments->count() ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Students</span>
                                    <span class="text-sm font-medium">{{ $totalEnrolled ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Average Grade</span>
                                    <span class="text-sm font-medium">{{ $averageGrade ?? 0 }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    @if(Auth::user()->role === 'student')
                    <button class="tab-button py-4 px-1 border-b-2 border-blue-500 text-blue-600 font-medium text-sm active" data-tab="assignments">
                        <i class="fas fa-tasks mr-2"></i>Assignments ({{ $assignments->count() ?? 0 }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="materials">
                        <i class="fas fa-file-alt mr-2"></i>Materials
                    </button>
                    @else
                    <button class="tab-button py-4 px-1 border-b-2 border-blue-500 text-blue-600 font-medium text-sm active" data-tab="overview">
                        <i class="fas fa-home mr-2"></i>Overview
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="assignments">
                        <i class="fas fa-tasks mr-2"></i>Assignments ({{ $assignments->count() ?? 0 }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="materials">
                        <i class="fas fa-file-alt mr-2"></i>Materials
                    </button>
                    @endif
                    @if(Auth::user()->role === 'instructor')
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="classmates">
                        <i class="fas fa-users mr-2"></i>Students ({{ $totalEnrolled ?? 0 }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm" data-tab="grades">
                        <i class="fas fa-chart-bar mr-2"></i>Grades
                    </button>
                    @endif
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="p-6">
                @if(Auth::user()->role === 'instructor')
                <!-- Overview Tab for Instructor -->
                <div id="overview" class="tab-content active">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Recent Announcements -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Announcements</h3>
                            @if(isset($announcements) && $announcements->count() > 0)
                            <div class="space-y-4">
                                @foreach($announcements->take(3) as $announcement)
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <h4 class="font-medium text-blue-900 mb-2">{{ $announcement->title }}</h4>
                                    <p class="text-blue-800 text-sm">{{ Str::limit($announcement->content, 100) }}</p>
                                    <p class="text-xs text-blue-600 mt-2">{{ $announcement->created_at->diffForHumans() }}</p>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-8">
                                <i class="fas fa-bullhorn text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500">No announcements yet</p>
                            </div>
                            @endif
                        </div>

                        <!-- Recent Activity / Enrollment Info -->
                        <div>
                            @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Enrollment</h3>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-green-900">Total Enrolled Students</h4>
                                        <p class="text-2xl font-bold text-green-700">{{ $totalEnrolled ?? 0 }}</p>
                                    </div>
                                    <div class="text-green-600">
                                        <i class="fas fa-users text-3xl"></i>
                                    </div>
                                </div>
                                @if($course->capacity)
                                <div class="mt-3">
                                    <div class="flex justify-between text-sm text-green-700 mb-1">
                                        <span>Capacity</span>
                                        <span>{{ $totalEnrolled ?? 0 }}/{{ $course->capacity }}</span>
                                    </div>
                                    <div class="w-full bg-green-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $course->capacity > 0 ? (($totalEnrolled ?? 0) / $course->capacity) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @if(isset($enrolledStudents) && $enrolledStudents->count() > 0)
                            <div class="space-y-2">
                                <h4 class="font-medium text-gray-900">Recent Enrollments</h4>
                                @foreach($enrolledStudents->take(5) as $student)
                                <div class="flex items-center space-x-3 p-2 bg-gray-50 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name ?? '', 0, 1)) }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $student->email }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            @else
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="text-center py-8">
                                <i class="fas fa-clock text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500">No recent activity</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @else
                <!-- Assignments Tab for Student (Active by default) -->
                @endif

                <!-- Assignments Tab -->
                <div id="assignments" class="tab-content @if(Auth::user()->role === 'student') active @endif">
                    @if($assignments && $assignments->count() > 0)
                    <div class="space-y-4">
                        @foreach($assignments as $assignment)
                        <div class="bg-white border border-blue-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-blue-900 mb-2">{{ $assignment->title }}</h4>
                                    <p class="text-gray-600 mb-3">{{ Str::limit($assignment->description, 100) }}</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span><i class="fas fa-calendar mr-1 text-blue-600"></i>Due: {{ $assignment->due_date ? $assignment->due_date->format('M j, Y') : 'No due date' }}</span>
                                        <span><i class="fas fa-star mr-1 text-yellow-500"></i>{{ $assignment->points ?? 0 }} points</span>
                                    </div>
                                </div>
                                <a href="{{ route('assignments.show', $assignment->id) }}" class="ml-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    View
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No assignments yet</p>
                    </div>
                    @endif
                </div>

                <!-- Materials Tab -->
                <div id="materials" class="tab-content">
                    <!-- Upload Materials Button (Instructor Only) -->
                    @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                    <div class="mb-6">
                        <button onclick="openUploadModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Upload Material
                        </button>
                    </div>
                    @endif

                    @if($materials && $materials->count() > 0)
                    <div class="space-y-4">
                        @foreach($materials as $material)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    @if($material->type === 'text')
                                    <i class="fas fa-file-text text-green-600 text-lg mr-3"></i>
                                    @elseif($material->storage_type === 'google_drive')
                                    <i class="fab fa-google-drive text-blue-600 text-lg mr-3"></i>
                                    @else
                                    <i class="fas fa-file-alt text-blue-600 text-lg mr-3"></i>
                                    @endif
                                    <h4 class="font-medium text-gray-900">{{ $material->title }}</h4>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if($material->type === 'text')
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Text</span>
                                    @elseif($material->storage_type === 'google_drive')
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Google Drive</span>
                                    @else
                                    <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded">Local File</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($material->description)
                            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($material->description, 80) }}</p>
                            @endif
                            
                            @if($material->type === 'text' && $material->content)
                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                <p class="text-sm text-gray-700">{{ Str::limit($material->content, 150) }}</p>
                                @if(strlen($material->content) > 150)
                                <button onclick="showFullContent({{ $material->id }})" class="text-blue-600 text-xs mt-1 hover:underline">
                                    Read more...
                                </button>
                                @endif
                            </div>
                            @endif
                            
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">{{ $material->created_at->format('M j, Y') }}</span>
                                <div class="flex space-x-2">
                                    @if($material->type === 'text')
                                    <button onclick="showFullContent({{ $material->id }})" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </button>
                                    @elseif($material->storage_type === 'local' && $material->file_path)
                                    <a href="{{ route('materials.download.local', $material->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </a>
                                    @elseif($material->storage_type === 'google_drive' && $material->google_drive_id)
                                    <a href="{{ route('materials.download.google', $material->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fab fa-google-drive mr-1"></i>Download
                                    </a>
                                    @endif
                                    @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                                    <button onclick="deleteMaterial({{ $material->id }})" class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No materials uploaded yet</p>
                        @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                        <button onclick="openUploadModal()" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Upload First Material
                        </button>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Classmates Tab -->
                <div id="classmates" class="tab-content">
                    @if(Auth::user()->role === 'instructor' && Auth::user()->id === $course->instructor_id)
                        <!-- Instructor View: Show enrolled students with details -->
                        @if(isset($enrolledStudents) && $enrolledStudents->count() > 0)
                        <div class="mb-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900">Enrolled Students ({{ $enrolledStudents->count() }})</h3>
                                @if($course->capacity)
                                <span class="text-sm text-gray-600">{{ $enrolledStudents->count() }}/{{ $course->capacity }} capacity</span>
                                @endif
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($enrolledStudents as $student)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-center mb-3">
                                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white text-sm font-medium">{{ strtoupper(substr($student->first_name ?? '', 0, 1) . substr($student->last_name ?? '', 0, 1)) }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</h4>
                                        <p class="text-sm text-gray-600">{{ $student->email }}</p>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <p>Student ID: {{ $student->id }}</p>
                                    <p>Enrolled: {{ $student->pivot->created_at ?? 'N/A' }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-12">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-600 mb-2">No Students Enrolled</h3>
                            <p class="text-gray-500">Students will appear here once they enroll in your course</p>
                        </div>
                        @endif
                    @else
                        <!-- Student View: Show classmates -->
                        @if($course->students && $course->students->count() > 1)
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Your Classmates ({{ $course->students->count() - 1 }})</h3>
                            <p class="text-sm text-gray-600">Other students enrolled in this course</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($course->students as $student)
                                @if($student->id !== Auth::id())
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white text-sm font-medium">{{ strtoupper(substr($student->first_name ?? '', 0, 1) . substr($student->last_name ?? '', 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</h4>
                                            <p class="text-sm text-gray-600">Classmate</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-12">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-600 mb-2">You're the Only Student</h3>
                            <p class="text-gray-500">Other students will appear here when they join the course</p>
                        </div>
                        @endif
                    @endif
                </div>

                <!-- Grades Tab -->
                <div id="grades" class="tab-content">
                    <div class="text-center py-12">
                        <i class="fas fa-chart-bar text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Grades section coming soon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Material Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Upload Material</h3>
                    <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Error Messages -->
                @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
                @endif

                @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('courses.materials.store', $course->id) }}" method="POST" enctype="multipart/form-data" id="materialForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Material Type</label>
                            <select name="material_type" id="materialType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" onchange="toggleMaterialInput()">
                                <option value="file">Upload File</option>
                                <option value="text">Text Content</option>
                            </select>
                        </div>

                        <!-- File Upload Section -->
                        <div id="fileSection">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Storage Type</label>
                                <select name="storage_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                    <option value="local">Local Storage</option>
                                    <option value="google_drive">Google Drive</option>
                                </select>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">File</label>
                                <input type="file" name="file" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Max file size: 10MB</p>
                            </div>
                        </div>

                        <!-- Text Content Section -->
                        <div id="textSection" style="display: none;">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Text Content</label>
                            <textarea name="text_content" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Enter your text content here..."></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeUploadModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" id="uploadBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                            <span id="uploadText">Upload</span>
                            <div id="uploadSpinner" class="hidden ml-2">
                                <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-open modal if there are errors
            @if($errors->any() || session('error'))
            openUploadModal();
            @endif

            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');

                    // Remove active class from all tabs and contents
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active', 'border-blue-500', 'text-blue-600');
                        btn.classList.add('border-transparent', 'text-gray-500');
                    });

                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });

                    // Add active class to clicked tab and corresponding content
                    button.classList.add('active', 'border-blue-500', 'text-blue-600');
                    button.classList.remove('border-transparent', 'text-gray-500');

                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });

        // Material upload modal functions
        function openUploadModal() {
            document.getElementById('uploadModal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
            // Reset form
            document.getElementById('materialForm').reset();
            toggleMaterialInput(); // Reset to default view
            // Reset upload button
            resetUploadButton();
        }

        // Reset upload button state
        function resetUploadButton() {
            const uploadBtn = document.getElementById('uploadBtn');
            const uploadText = document.getElementById('uploadText');
            const uploadSpinner = document.getElementById('uploadSpinner');
            
            uploadBtn.disabled = false;
            uploadText.textContent = 'Upload';
            uploadSpinner.classList.add('hidden');
        }

        // Toggle between file upload and text content
        function toggleMaterialInput() {
            const materialType = document.getElementById('materialType').value;
            const fileSection = document.getElementById('fileSection');
            const textSection = document.getElementById('textSection');
            const fileInput = document.querySelector('input[name="file"]');

            if (materialType === 'text') {
                fileSection.style.display = 'none';
                textSection.style.display = 'block';
                fileInput.removeAttribute('required');
            } else {
                fileSection.style.display = 'block';
                textSection.style.display = 'none';
                fileInput.setAttribute('required', 'required');
            }
        }

        // Handle form submission
        document.getElementById('materialForm').addEventListener('submit', function(e) {
            const uploadBtn = document.getElementById('uploadBtn');
            const uploadText = document.getElementById('uploadText');
            const uploadSpinner = document.getElementById('uploadSpinner');
            
            // Show loading state
            uploadBtn.disabled = true;
            uploadText.textContent = 'Uploading...';
            uploadSpinner.classList.remove('hidden');
        });

        // Show full text content in modal
        function showFullContent(materialId) {
            // Find the material in the DOM
            const materialContainer = document.querySelector(`[data-material-id="${materialId}"]`);
            if (!materialContainer) {
                alert('Material not found');
                return;
            }

            const fullContent = materialContainer.getAttribute('data-full-content');
            const materialTitle = materialContainer.querySelector('.font-medium').textContent;

            // Create modal for showing full content
            const modalHtml = `
                <div id="contentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-[80vh] overflow-y-auto">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold">${materialTitle}</h3>
                            <button onclick="closeContentModal()" class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="prose max-w-none whitespace-pre-wrap">${fullContent}</div>
                        </div>
                        <div class="p-6 border-t border-gray-200 flex justify-end">
                            <button onclick="closeContentModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            `;

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }

        function closeContentModal() {
            const modal = document.getElementById('contentModal');
            if (modal) {
                modal.remove();
            }
        }

        function deleteMaterial(materialId) {
            if (confirm('Are you sure you want to delete this material?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/courses/{{ $course->id }}/materials/${materialId}`;

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';

                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>

</html>