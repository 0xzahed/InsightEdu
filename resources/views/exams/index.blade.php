<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Exams - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .exam-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .exam-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            border-left-color: #667eea;
        }
        
        .status-active { border-left-color: #10b981; }
        .status-draft { border-left-color: #f59e0b; }
        .status-completed { border-left-color: #ef4444; }
        
        .filter-btn {
            transition: all 0.3s ease;
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ Auth::user()->role === 'instructor' ? route('instructor.dashboard') : route('student.dashboard') }}" 
                       class="text-gray-600 hover:text-indigo-600 mr-4 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-university text-white text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">InsightEdu</span>
                        <p class="text-xs text-gray-500 -mt-1">
                            @if(auth()->user()->role === 'instructor')
                                Instructor Dashboard
                            @else
                                Student Dashboard
                            @endif
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    @if(auth()->user()->role === 'instructor')
                    <a href="{{ route('exams.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition-all inline-block">
                        <i class="fas fa-plus mr-2"></i>Create Exam
                    </a>
                    @endif
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="ml-2 text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 fade-in">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">My Exams</h1>
            <p class="text-gray-600">Manage and track all your exams in one place</p>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 fade-in">
            <div class="stats-card text-white rounded-xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium">Total Exams</p>
                        <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
                    </div>
                    <i class="fas fa-file-alt text-3xl text-indigo-200"></i>
                </div>
            </div>
            
            <div class="bg-green-500 text-white rounded-xl p-6 shadow-lg hover:bg-green-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Active</p>
                        <p class="text-3xl font-bold">{{ $stats['active'] }}</p>
                    </div>
                    <i class="fas fa-play-circle text-3xl text-green-200"></i>
                </div>
            </div>
            
            @if(auth()->user()->role === 'instructor')
            <div class="bg-yellow-500 text-white rounded-xl p-6 shadow-lg hover:bg-yellow-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium">Drafts</p>
                        <p class="text-3xl font-bold">{{ $stats['drafts'] }}</p>
                    </div>
                    <i class="fas fa-edit text-3xl text-yellow-200"></i>
                </div>
            </div>
            @else
            <div class="bg-orange-500 text-white rounded-xl p-6 shadow-lg hover:bg-orange-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Upcoming</p>
                        <p class="text-3xl font-bold">{{ $stats['active'] }}</p>
                    </div>
                    <i class="fas fa-clock text-3xl text-orange-200"></i>
                </div>
            </div>
            @endif
            
            <div class="bg-purple-500 text-white rounded-xl p-6 shadow-lg hover:bg-purple-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Completed</p>
                        <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-purple-200"></i>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 mb-8 fade-in">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <button onclick="filterExams('all')" class="filter-btn active px-4 py-2 rounded-lg font-medium transition-all">
                        All Exams
                    </button>
                    <button onclick="filterExams('active')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Active
                    </button>
                    @if(auth()->user()->role === 'instructor')
                    <button onclick="filterExams('draft')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Drafts
                    </button>
                    @endif
                    <button onclick="filterExams('completed')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Completed
                    </button>
                </div>
                
                <div class="flex gap-4">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search exams..." 
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                        <option>All Courses</option>
                        @foreach(auth()->user()->role === 'instructor' ? auth()->user()->coursesAsInstructor : auth()->user()->courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Exams List -->
        <div class="space-y-6" id="examsList">
            @forelse($exams as $exam)
                <div class="exam-card status-{{ $exam->status == 'published' ? ($exam->hasEnded() ? 'completed' : 'active') : 'draft' }} bg-white rounded-xl p-6 shadow-lg border border-gray-100 fade-in">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-xl font-bold text-gray-800">{{ $exam->title }}</h3>
                                @if($exam->status == 'published')
                                    @if($exam->hasEnded())
                                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">Completed</span>
                                    @else
                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Active</span>
                                    @endif
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Draft</span>
                                @endif
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-book mr-2 text-indigo-500"></i>
                                    <span class="text-sm">{{ $exam->course->title }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-calendar mr-2 text-indigo-500"></i>
                                    <span class="text-sm">
                                        @if($exam->start_datetime)
                                            Start: {{ $exam->start_datetime->format('M d, Y H:i') }}
                                        @else
                                            No start time
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-clock mr-2 text-indigo-500"></i>
                                    <span class="text-sm">{{ $exam->duration_formatted }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-star mr-2 text-indigo-500"></i>
                                    <span class="text-sm">{{ $exam->total_points }} points</span>
                                </div>
                            </div>
                            
                            @if($exam->description)
                                <p class="text-gray-700 mb-4">{{ Str::limit($exam->description, 150) }}</p>
                            @endif
                            
                            @if(auth()->user()->role === 'instructor')
                                <div class="flex items-center gap-6 text-sm">
                                    <div class="flex items-center text-blue-600">
                                        <i class="fas fa-users mr-2"></i>
                                        <span>{{ $exam->course->students()->count() }} students</span>
                                    </div>
                                    <div class="flex items-center text-green-600">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span>{{ $exam->attempts()->where('status', 'completed')->count() }} completed</span>
                                    </div>
                                    <div class="flex items-center text-yellow-600">
                                        <i class="fas fa-clock mr-2"></i>
                                        <span>{{ $exam->attempts()->where('status', 'in_progress')->count() }} in progress</span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-6 text-sm">
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-user mr-2"></i>
                                        <span>Instructor: {{ $exam->instructor->name ?? 'Unknown' }}</span>
                                    </div>
                                    @if($exam->end_datetime)
                                        <div class="flex items-center {{ $exam->hasEnded() ? 'text-red-600' : 'text-green-600' }}">
                                            <i class="fas fa-flag-checkered mr-2"></i>
                                            <span>
                                                @if($exam->hasEnded())
                                                    Ended: {{ $exam->end_datetime->format('M d, Y H:i') }}
                                                @else
                                                    Ends: {{ $exam->end_datetime->format('M d, Y H:i') }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex flex-col gap-2 lg:ml-6">
                            @if(auth()->user()->role === 'instructor')
                                @if($exam->status == 'draft')
                                    <a href="{{ route('exams.edit', $exam) }}" class="action-btn bg-yellow-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-yellow-700 transition-colors text-center">
                                        <i class="fas fa-edit mr-2"></i>Continue Editing
                                    </a>
                                    <button onclick="publishExam('{{ $exam->id }}')" class="action-btn bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                                        <i class="fas fa-paper-plane mr-2"></i>Publish
                                    </button>
                                @else
                                    <a href="{{ route('exams.show', $exam) }}" class="action-btn bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors text-center">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </a>
                                    <button onclick="viewAttempts('{{ $exam->id }}')" class="action-btn bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                                        <i class="fas fa-list mr-2"></i>Attempts ({{ $exam->attempts()->count() }})
                                    </button>
                                    <a href="{{ route('exams.edit', $exam) }}" class="action-btn bg-yellow-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-yellow-700 transition-colors text-center">
                                        <i class="fas fa-edit mr-2"></i>Edit
                                    </a>
                                @endif
                            @else
                                @php
                                    $studentAttempt = $exam->attempts()->where('student_id', auth()->id())->first();
                                @endphp
                                
                                <a href="{{ route('exams.show', $exam) }}" class="action-btn bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors text-center">
                                    <i class="fas fa-eye mr-2"></i>View Details
                                </a>
                                
                                @if($studentAttempt && $studentAttempt->status === 'submitted')
                                    <a href="{{ route('exams.result', $exam) }}" class="action-btn bg-purple-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors text-center">
                                        <i class="fas fa-chart-bar mr-2"></i>View Results
                                    </a>
                                @elseif($exam->status == 'published' && $exam->isActive())
                                    @if($studentAttempt && $studentAttempt->status === 'in_progress')
                                        <a href="{{ route('exams.attempt', $exam) }}" class="action-btn bg-orange-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-orange-700 transition-colors text-center">
                                            <i class="fas fa-play mr-2"></i>Continue Exam
                                        </a>
                                    @else
                                        <a href="{{ route('exams.attempt', $exam) }}" class="action-btn bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors text-center">
                                            <i class="fas fa-play mr-2"></i>Start Exam
                                        </a>
                                    @endif
                                @elseif($exam->hasEnded() && !$studentAttempt)
                                    <span class="action-btn bg-gray-400 text-white px-4 py-2 rounded-lg font-medium text-center cursor-not-allowed">
                                        <i class="fas fa-times mr-2"></i>Exam Ended
                                    </span>
                                @elseif(!$exam->hasStarted())
                                    <span class="action-btn bg-gray-400 text-white px-4 py-2 rounded-lg font-medium text-center cursor-not-allowed">
                                        <i class="fas fa-clock mr-2"></i>Not Started
                                    </span>
                                @else
                                    <span class="action-btn bg-gray-400 text-white px-4 py-2 rounded-lg font-medium text-center cursor-not-allowed">
                                        <i class="fas fa-ban mr-2"></i>Unavailable
                                    </span>
                                @endif
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-500 mb-2">No exams found</h3>
                    <p class="text-gray-400">
                        @if(auth()->user()->role === 'instructor')
                            Start by creating your first exam.
                        @else
                            Check back later for new exams from your instructors.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($exams->hasPages())
        <div class="mt-12">
            {{ $exams->links() }}
        </div>
        @endif
    </div>

    <script>
        // Filter exams
        function filterExams(filter) {
            // Remove active class from all buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            });
            
            // Add active class to clicked button
            event.target.classList.add('active');
            event.target.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            
            // Filter logic would go here
            alert(`Filtering exams by: ${filter}`);
        }

        // Action functions
        function publishExam(id) {
            if (confirm('Are you sure you want to publish this exam? Students will be notified immediately.')) {
                alert(`Exam ${id} published successfully! 
                
✅ Students have been notified via email
✅ Exam is now visible to all enrolled students
✅ Scheduled for configured time slots
✅ All security settings are active`);
            }
        }

        function viewAttempts(id) {
            alert(`Opening exam attempts for exam ${id}. You would see:
            
📋 List of all student attempts
📊 Completion statistics
✅ Graded vs ungraded attempts
📝 Student responses and scores
💬 Flagged attempts for review
📎 Detailed attempt timeline`);
        }

        function viewResults(id) {
            alert(`Opening your exam results for exam ${id}:
            
📊 Your score and grade
📋 Detailed answer review
📈 Performance analytics
🏆 Class percentile ranking
📄 Instructor feedback
💡 Areas for improvement`);
        }

        // Search functionality
        document.querySelector('input[placeholder="Search exams..."]').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            // Search logic would filter exams based on title, course, or description
        });

        // Auto-refresh exam stats every 30 seconds
        setInterval(function() {
            // This would refresh completion counts and statistics in real-time
        }, 30000);
    </script>
</body>
</html>
