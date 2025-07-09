<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} - InsightEdu</title>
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
                    <a href="{{ route('student.dashboard') }}" class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-4">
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
                <div class="h-48 bg-gradient-to-r from-blue-600 to-purple-600"></div>
                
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
                                        <p class="font-medium">{{ $scheduleInfo['days'] }} • {{ $scheduleInfo['time'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-blue-600 mr-3"></i>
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

                        <!-- Progress Card -->
                        <div class="lg:w-80 mt-6 lg:mt-0">
                            <div class="bg-gray-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-4">Course Progress</h3>
                                <div class="mb-4">
                                    <div class="flex justify-between text-sm mb-2">
                                        <span class="text-gray-600">Overall Progress</span>
                                        <span class="font-medium">{{ $progressPercentage }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-blue-600 h-3 rounded-full progress-bar" style="width: {{ $progressPercentage }}%"></div>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Assignments</span>
                                        <span class="text-sm font-medium">{{ $assignments->count() }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Classmates</span>
                                        <span class="text-sm font-medium">{{ $totalEnrolled }}</span>
                                    </div>
                                    @if($averageGrade)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Average Grade</span>
                                        <span class="text-sm font-medium">{{ $averageGrade }}%</span>
                                    </div>
                                    @endif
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
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="assignments">
                        <i class="fas fa-tasks mr-2"></i>Assignments ({{ $assignments->count() }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="materials">
                        <i class="fas fa-file-alt mr-2"></i>Materials
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="discussions">
                        <i class="fas fa-comments mr-2"></i>Discussions
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="classmates">
                        <i class="fas fa-users mr-2"></i>Classmates ({{ $totalEnrolled }})
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="grades">
                        <i class="fas fa-chart-bar mr-2"></i>Grades
                    </button>
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div class="tab-content active" id="overview">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Recent Announcements -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Announcements</h3>
                            <div class="space-y-4">
                                @forelse($announcements as $announcement)
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-start">
                                        <i class="fas fa-bullhorn text-blue-600 mt-1 mr-3"></i>
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $announcement->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ $announcement->content }}</p>
                                            <p class="text-xs text-gray-500 mt-2">{{ $announcement->created_at->format('M j, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-bullhorn text-4xl text-gray-300 mb-4"></i>
                                    <p>No announcements yet.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="space-y-4">
                                @forelse($activities as $activity)
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check text-green-600 text-sm"></i>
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
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div class="tab-content" id="assignments">
                    <div class="space-y-4">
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
                                    </div>
                                </div>
                                <div class="ml-6">
                                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-upload mr-2"></i>Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 text-gray-500">
                            <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No assignments yet.</p>
                            <p class="text-sm">Assignments will appear here when they are posted.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Materials Tab -->
                <div class="tab-content" id="materials">
                    <div class="space-y-4">
                        @forelse($materials as $material)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 card-hover">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center flex-1">
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                                        @if(str_contains($material->file_type, 'pdf'))
                                            <i class="fas fa-file-pdf text-red-600"></i>
                                        @elseif(str_contains($material->file_type, 'image'))
                                            <i class="fas fa-file-image text-green-600"></i>
                                        @elseif(str_contains($material->file_type, 'video'))
                                            <i class="fas fa-file-video text-purple-600"></i>
                                        @elseif(str_contains($material->file_type, 'document') || str_contains($material->file_type, 'word'))
                                            <i class="fas fa-file-word text-blue-600"></i>
                                        @elseif(str_contains($material->file_type, 'excel') || str_contains($material->file_type, 'spreadsheet'))
                                            <i class="fas fa-file-excel text-green-600"></i>
                                        @elseif(str_contains($material->file_type, 'powerpoint') || str_contains($material->file_type, 'presentation'))
                                            <i class="fas fa-file-powerpoint text-orange-600"></i>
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
                                        <p class="text-xs text-gray-400 mt-1">
                                            Posted by {{ $material->instructor->first_name }} {{ $material->instructor->last_name }} 
                                            • {{ $material->created_at->format('M j, Y g:i A') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-4 flex space-x-2">
                                    @if($material->storage_type === 'google_drive' && $material->is_public)
                                    <a href="https://drive.google.com/file/d/{{ $material->google_drive_id }}/view" target="_blank" 
                                       class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    @endif
                                    <a href="{{ $material->download_url }}" 
                                       class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-sm"
                                       @if($material->storage_type === 'google_drive') target="_blank" @endif>
                                        <i class="fas fa-download mr-1"></i>Download
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 text-gray-500">
                            <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No course materials yet.</p>
                            <p class="text-sm">Materials will be posted here by your instructor.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Discussions Tab -->
                <div class="tab-content" id="discussions">
                    <div class="space-y-4">
                        @forelse($discussions as $discussion)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 card-hover">
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-gray-900">{{ $discussion->title }}</h4>
                                        <span class="text-sm text-gray-500">{{ $discussion->created_at->format('M j, Y') }}</span>
                                    </div>
                                    <p class="text-gray-600 mb-3">{{ $discussion->excerpt }}</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span><i class="fas fa-user mr-1"></i>{{ $discussion->author }}</span>
                                        <span><i class="fas fa-comments mr-1"></i>{{ $discussion->replies_count }} replies</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 text-gray-500">
                            <i class="fas fa-comments text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No discussions yet.</p>
                            <p class="text-sm">Start a conversation with your classmates and instructor.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Classmates Tab -->
                <div class="tab-content" id="classmates">
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Enrolled Students ({{ $totalEnrolled }})</h3>
                            <div class="text-sm text-gray-500">
                                Course: {{ $course->title }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($enrolledStudents as $student)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 card-hover">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-white font-semibold text-lg">
                                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $student->user_id }}</p>
                                    <p class="text-xs text-gray-400">Enrolled: {{ \Carbon\Carbon::parse($student->pivot->created_at)->format('M j, Y') }}</p>
                                </div>
                                @if($student->id !== Auth::user()->id)
                                <div class="ml-2">
                                    <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors" title="Send Message">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                                @else
                                <div class="ml-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        You
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No students enrolled yet.</p>
                            <p class="text-sm">Be the first to join this course!</p>
                        </div>
                        @endforelse
                    </div>

                    @if($totalEnrolled > 0)
                    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                            <div>
                                <h4 class="font-medium text-blue-900">Class Information</h4>
                                <p class="text-sm text-blue-700 mt-1">
                                    There are {{ $totalEnrolled }} students enrolled in this course. 
                                    Connect with your classmates for study groups and collaboration.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Grades Tab -->
                <div class="tab-content" id="grades">
                    <div class="space-y-4">
                        @forelse($grades as $grade)
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $grade->assignment_title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $grade->type }} • Submitted {{ $grade->submitted_at->format('M j, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-green-600">{{ $grade->score }}%</div>
                                    <p class="text-sm text-gray-500">{{ $grade->points_earned }}/{{ $grade->total_points }} points</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 text-gray-500">
                            <i class="fas fa-chart-bar text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg">No grades yet.</p>
                            <p class="text-sm">Your grades will appear here once assignments are graded.</p>
                        </div>
                        @endforelse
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
        });
    </script>
</body>
</html>
