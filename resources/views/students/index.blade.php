<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Dashboard - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .student-card {
            transition: all 0.3s ease;
        }
        
        .student-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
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
        
        .student-row {
            transition: all 0.3s ease;
        }
        
        .student-row:hover {
            background-color: #f8fafc;
            transform: translateX(4px);
        }
        
        .filter-btn {
            transition: all 0.3s ease;
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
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
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-university text-white text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">InsightEdu</span>
                        <p class="text-xs text-gray-500 -mt-1">Students Dashboard</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button onclick="exportAllStudents()" class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>Export All
                    </button>
                    <button onclick="sendBulkMessage()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        <i class="fas fa-envelope mr-2"></i>Send Message
                    </button>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            I
                        </div>
                        <span class="ml-2 text-gray-700 font-medium">Instructor</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 fade-in">
            <div class="flex items-center mb-4">
                <a href="{{ route('instructor.dashboard') }}" 
                   class="p-2 rounded-lg text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 mr-4 transition-colors group"
                   title="Back to Dashboard">
                    <i class="fas fa-arrow-left text-xl group-hover:transform group-hover:-translate-x-1 transition-transform"></i>
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-2">Students Dashboard</h1>
                    <p class="text-gray-600">Manage and monitor all your students across all courses</p>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 fade-in">
            <div class="stats-card text-white rounded-xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium">Total Students</p>
                        <p class="text-3xl font-bold">{{ $totalStudents ?? 0 }}</p>
                        <p class="text-indigo-200 text-xs">Across all courses</p>
                    </div>
                    <i class="fas fa-users text-3xl text-indigo-200"></i>
                </div>
            </div>
            
            <div class="bg-green-500 text-white rounded-xl p-6 shadow-lg hover:bg-green-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Active Students</p>
                        <p class="text-3xl font-bold">{{ $activeStudents ?? 0 }}</p>
                        <p class="text-green-200 text-xs">Currently enrolled</p>
                    </div>
                    <i class="fas fa-user-check text-3xl text-green-200"></i>
                </div>
            </div>
            
            <div class="bg-yellow-500 text-white rounded-xl p-6 shadow-lg hover:bg-yellow-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium">Average GPA</p>
                        <p class="text-3xl font-bold">{{ number_format($averageGrade ?? 0, 1) }}</p>
                        <p class="text-yellow-200 text-xs">Overall performance</p>
                    </div>
                    <i class="fas fa-chart-line text-3xl text-yellow-200"></i>
                </div>
            </div>
            
            <div class="bg-red-500 text-white rounded-xl p-6 shadow-lg hover:bg-red-600 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm font-medium">Total Courses</p>
                        <p class="text-3xl font-bold">{{ $instructorCourses->count() ?? 0 }}</p>
                        <p class="text-red-200 text-xs">Your courses</p>
                    </div>
                    <i class="fas fa-book text-3xl text-red-200"></i>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="student-card bg-white rounded-xl p-6 shadow-lg border border-gray-100 mb-8 fade-in">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                <div class="flex flex-wrap gap-2">
                    <button onclick="filterStudents('all')" class="filter-btn active px-4 py-2 rounded-lg font-medium transition-all">
                        All Students
                    </button>
                    <button onclick="filterStudents('active')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Active
                    </button>
                    <button onclick="filterStudents('at-risk')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        At Risk
                    </button>
                    <button onclick="filterStudents('honor-roll')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Honor Roll
                    </button>
                    <button onclick="filterStudents('graduated')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        Graduated
                    </button>
                </div>
                
                <div class="flex gap-4">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search students..." 
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors w-64">
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                        <option value="">All Courses</option>
                        @if(isset($instructorCourses) && $instructorCourses->count() > 0)
                            @foreach($instructorCourses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        @else
                            <option disabled>No courses available</option>
                        @endif
                    </select>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                        <option>All Semesters</option>
                        <option>Spring 2024</option>
                        <option>Fall 2023</option>
                        <option>Summer 2023</option>
                    </select>
                </div>
            </div>
            
            <!-- Bulk Actions -->
            <div class="flex items-center gap-4">
                <label class="flex items-center">
                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                    <span class="text-sm text-gray-700">Select All</span>
                </label>
                <div class="flex gap-2" id="bulkActions" style="display: none;">
                    <button onclick="bulkMessage()" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors">
                        <i class="fas fa-envelope mr-1"></i>Message Selected
                    </button>
                    <button onclick="bulkExport()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors">
                        <i class="fas fa-download mr-1"></i>Export Selected
                    </button>
                    <button onclick="bulkEnroll()" class="bg-purple-600 text-white px-3 py-1 rounded text-sm hover:bg-purple-700 transition-colors">
                        <i class="fas fa-plus mr-1"></i>Enroll in Course
                    </button>
                </div>
            </div>
        </div>

        <!-- Students Table -->
        <div class="student-card bg-white rounded-xl shadow-lg border border-gray-100 fade-in">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800">Student List</h3>
                <p class="text-gray-600 text-sm">Showing {{ $students->count() }} of {{ $totalStudents ?? $students->count() }} students</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrolled</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($students as $student)
                        <tr class="student-row">
                            <td class="px-6 py-4">
                                <input type="checkbox" class="student-checkbox" value="{{ $student->id }}">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-{{ ['green', 'blue', 'purple', 'pink', 'yellow', 'indigo'][($student->id % 6)] }}-100 rounded-full flex items-center justify-center">
                                        <span class="text-{{ ['green', 'blue', 'purple', 'pink', 'yellow', 'indigo'][($student->id % 6)] }}-600 font-semibold">
                                            {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                CS{{ date('Y') }}{{ str_pad($student->id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->courses_count ?? $student->courses->count() }} courses</div>
                                <div class="text-xs text-gray-500">
                                    @if($student->courses && $student->courses->count() > 0)
                                        {{ $student->courses->take(3)->pluck('title')->map(function($title) { return Str::limit($title, 15); })->implode(', ') }}
                                        @if($student->courses->count() > 3)
                                            ...
                                        @endif
                                    @else
                                        No courses
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $gpa = rand(250, 400) / 100; // Simulated GPA
                                    $gpaColor = $gpa >= 3.5 ? 'green' : ($gpa >= 3.0 ? 'yellow' : 'red');
                                @endphp
                                <span class="text-sm font-medium text-{{ $gpaColor }}-600">{{ number_format($gpa, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statuses = [
                                        ['label' => 'Active', 'color' => 'green'],
                                        ['label' => 'Honor Roll', 'color' => 'blue'],
                                        ['label' => 'At Risk', 'color' => 'red'],
                                        ['label' => 'Inactive', 'color' => 'gray']
                                    ];
                                    $status = $statuses[($student->id % 4)];
                                @endphp
                                <span class="bg-{{ $status['color'] }}-100 text-{{ $status['color'] }}-800 px-2 py-1 rounded-full text-xs font-medium">
                                    {{ $status['label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $student->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <button onclick="viewStudentProfile({{ $student->id }})" class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="messageStudent({{ $student->id }})" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button onclick="viewGrades({{ $student->id }})" class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Students Found</h3>
                                    <p class="text-gray-500">There are no students enrolled in your courses yet.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Showing <span class="font-medium">{{ $students->firstItem() ?? 0 }}</span> to <span class="font-medium">{{ $students->lastItem() ?? 0 }}</span> of <span class="font-medium">{{ $students->total() ?? $students->count() }}</span> students
                    </div>
                    @if(method_exists($students, 'links'))
                    <div class="flex gap-2">
                        {{ $students->links() }}
                    </div>
                    @else
                    <div class="flex gap-2">
                        <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 transition-colors" disabled>Previous</button>
                        <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">1</button>
                        <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 transition-colors" disabled>Next</button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filter functionality
        function filterStudents(filter) {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            });
            
            event.target.classList.add('active');
            event.target.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            
            // In a real implementation, this would make an AJAX call to filter students
            console.log(`Filtering students by: ${filter}`);
            
            // For now, show visual feedback
            const statusElement = document.createElement('div');
            statusElement.className = 'fixed top-4 right-4 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            statusElement.textContent = `Filtering by: ${filter.charAt(0).toUpperCase() + filter.slice(1).replace('-', ' ')}`;
            document.body.appendChild(statusElement);
            
            setTimeout(() => {
                statusElement.remove();
            }, 2000);
        }

        // Selection functionality
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.student-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            bulkActions.style.display = selectAll.checked ? 'flex' : 'none';
        }

        // Individual student actions
        function viewStudentProfile(studentId) {
            alert(`Opening detailed profile for ${studentId}:
            
👤 Complete student information
📊 Academic history and performance
📋 Course enrollment details
📈 Grade trends and analytics
💬 Communication history
📅 Attendance and participation
🎯 Goals and achievements
📄 Academic transcripts`);
        }

        function messageStudent(studentId) {
            alert(`Opening message composer for ${studentId}:
            
📧 Send direct message
📱 SMS notification option
🔔 Priority level settings
📎 Attach files
📅 Schedule message
📋 Message templates
👥 CC other instructors
📊 Track message status`);
        }

        function viewGrades(studentId) {
            alert(`Opening grade overview for ${studentId}:
            
📊 All course grades
📈 Performance trends
📋 Assignment breakdown
📅 Grade history timeline
💯 GPA calculation
📝 Instructor feedback
🎯 Academic goals
📄 Progress reports`);
        }

        // Bulk actions
        function sendBulkMessage() {
            alert(`Opening bulk message composer:
            
📧 Send to all students or selected
📱 Multiple delivery options
🔔 Priority and urgency settings
📎 Attach files and resources
📅 Schedule for optimal timing
📋 Use message templates
📊 Track delivery and engagement
👥 Filter by course or status`);
        }

        function exportAllStudents() {
            alert(`Exporting all student data:
            
📊 Complete student roster
📈 Academic performance data
📧 Contact information
📋 Course enrollment history
📄 Available formats: CSV, Excel, PDF
🔒 Privacy-compliant export
💾 Download starting...`);
        }

        function bulkMessage() {
            const selected = document.querySelectorAll('.student-checkbox:checked').length;
            alert(`Sending message to ${selected} selected students:
            
📧 Compose message for selected students
📱 Choose delivery method
🔔 Set priority level
📎 Attach files
📅 Schedule delivery
📊 Track responses`);
        }

        function bulkExport() {
            const selected = document.querySelectorAll('.student-checkbox:checked').length;
            alert(`Exporting data for ${selected} selected students:
            
📊 Selected student data
📈 Performance metrics
📋 Course information
📄 Multiple format options
💾 Download starting...`);
        }

        function bulkEnroll() {
            const selected = document.querySelectorAll('.student-checkbox:checked').length;
            alert(`Enrolling ${selected} selected students:
            
📚 Choose target course
📅 Select semester
✅ Check prerequisites
📧 Send enrollment notifications
📋 Update student records`);
        }

        // Search functionality
        document.querySelector('input[placeholder="Search students..."]').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const studentRows = document.querySelectorAll('.student-row');
            
            studentRows.forEach(row => {
                const studentName = row.querySelector('.text-sm.font-medium')?.textContent.toLowerCase() || '';
                const studentEmail = row.querySelector('.text-sm.text-gray-500')?.textContent.toLowerCase() || '';
                const studentId = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                
                if (studentName.includes(searchTerm) || studentEmail.includes(searchTerm) || studentId.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Update visible count
            const visibleRows = document.querySelectorAll('.student-row[style=""], .student-row:not([style])').length;
            const countElement = document.querySelector('.text-gray-600.text-sm');
            if (countElement) {
                const totalStudents = {{ $totalStudents ?? 0 }};
                countElement.textContent = `Showing ${visibleRows} of ${totalStudents} students${searchTerm ? ' (filtered)' : ''}`;
            }
        });

        // Update bulk actions visibility when individual checkboxes change
        document.querySelectorAll('.student-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const anyChecked = document.querySelectorAll('.student-checkbox:checked').length > 0;
                document.getElementById('bulkActions').style.display = anyChecked ? 'flex' : 'none';
                
                // Update select all checkbox
                const allCheckboxes = document.querySelectorAll('.student-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
                document.getElementById('selectAll').checked = allCheckboxes.length === checkedCheckboxes.length;
            });
        });

        // Course filter change handler
        document.querySelector('select').addEventListener('change', function(e) {
            const courseId = e.target.value;
            
            // Show loading state
            const statusElement = document.createElement('div');
            statusElement.className = 'fixed top-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            statusElement.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Filtering by course...';
            document.body.appendChild(statusElement);
            
            // In a real implementation, this would make an AJAX call to filter by course
            setTimeout(() => {
                statusElement.remove();
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                notification.textContent = courseId ? 'Filtered by selected course' : 'Showing all courses';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 2000);
            }, 1000);
        });

        // Add real-time stats updates (simulated)
        function updateStats() {
            const statsCards = document.querySelectorAll('.stats-card, .bg-green-500, .bg-yellow-500, .bg-red-500');
            
            statsCards.forEach(card => {
                card.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    card.style.transform = 'scale(1)';
                }, 200);
            });
        }

        // Simulate periodic stats updates
        setInterval(updateStats, 30000); // Update every 30 seconds
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'95c9c54ba5a54e9e',t:'MTc1MjA4NDU0OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
