@extends('layouts.dashboard')

@section('title', 'Course Enrollment')

@section('styles')
<style>
    .course-card {
        transition: all 0.3s ease;
    }

    .course-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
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

    .progress-ring {
        transform: rotate(-90deg);
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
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

    .seat-available {
        background-color: #10b981;
    }

    .seat-limited {
        background-color: #f59e0b;
    }

    .seat-full {
        background-color: #ef4444;
    }
</style>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Enrollment Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">Enrolled Courses</p>
                    <p class="text-3xl font-bold">{{ $stats['enrolled_courses'] ?? 0 }}</p>
                </div>
                <i class="fas fa-book-open text-3xl text-blue-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Total Credits</p>
                    <p class="text-3xl font-bold">{{ $stats['total_credits'] ?? 0 }}</p>
                </div>
                <i class="fas fa-calculator text-3xl text-green-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100">Available Courses</p>
                    <p class="text-3xl font-bold">{{ $stats['available_courses'] ?? 0 }}</p>
                </div>
                <i class="fas fa-list text-3xl text-purple-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100">Total Courses</p>
                    <p class="text-3xl font-bold">{{ $stats['total_courses'] ?? 0 }}</p>
                </div>
                <i class="fas fa-book text-3xl text-orange-200"></i>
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
                        <button onclick="filterCourses('limited')" class="filter-tab w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            Limited Seats
                        </button>
                        <button onclick="filterCourses('full')" class="filter-tab w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            Full
                        </button>
                    </div>
                </div>

                <!-- Department Filter -->
                <div class="p-6 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800 mb-4">Department</h3>
                    <select id="departmentFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">All Departments</option>
                        <option value="CSE">Computer Science</option>
                        <option value="EEE">Electrical Engineering</option>
                        <option value="BBA">Business Administration</option>
                        <option value="ENG">English</option>
                        <option value="MATH">Mathematics</option>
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
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option>Sort by Name</option>
                        <option>Sort by Credits</option>
                        <option>Sort by Availability</option>
                    </select>
                </div>
            </div>

            <!-- Course Cards -->
            <div id="courseContainer" class="space-y-6">
                @forelse($availableCourses ?? [] as $course)
                <div class="course-card bg-white rounded-xl shadow-sm border border-gray-200 p-6"
                    data-status="available"
                    data-department="{{ $course->department }}"
                    data-credits="{{ $course->credits }}"
                    data-has-password="{{ $course->has_password ? 'true' : 'false' }}">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold text-gray-800">{{ $course->title }}</h3>
                                @if($course->available_seats > 10)
                                <span class="ml-3 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    <span class="seat-indicator seat-available"></span>Available
                                </span>
                                @elseif($course->available_seats > 0)
                                <span class="ml-3 px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                    <span class="seat-indicator seat-limited"></span>Limited
                                </span>
                                @else
                                <span class="ml-3 px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                    <span class="seat-indicator seat-full"></span>Full
                                </span>
                                @endif
                            </div>
                            <p class="text-gray-600 mb-2">{{ $course->course_code }} • {{ $course->credits }} Credits • {{ $course->instructor_name ?? 'Instructor TBA' }}</p>
                            <p class="text-gray-500 text-sm">{{ Str::limit($course->description, 120) }}</p>
                        </div>
                        <div class="text-right ml-6">
                            <div class="text-2xl font-bold {{ $course->available_seats > 10 ? 'text-indigo-600' : ($course->available_seats > 0 ? 'text-orange-600' : 'text-red-600') }}">
                                {{ $course->available_seats }}
                            </div>
                            <div class="text-xs text-gray-500">seats left</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm">
                        <div>
                            <span class="text-gray-500">Schedule:</span>
                            <p class="font-medium">{{ $course->schedule ?? 'TBA' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Room:</span>
                            <p class="font-medium">{{ $course->room ?? 'TBA' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Prerequisites:</span>
                            <p class="font-medium">{{ $course->prerequisites ?? 'None' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Capacity:</span>
                            <p class="font-medium">{{ $course->max_capacity }} students</p>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <button onclick="showCourseDetails('{{ $course->id }}')" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                <i class="fas fa-info-circle mr-1"></i>Details
                            </button>
                            <button class="text-gray-600 hover:text-gray-700">
                                <i class="fas fa-heart mr-1"></i>Wishlist
                            </button>
                        </div>
                        <button onclick="enrollCourse('{{ $course->id }}')" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                            <i class="fas fa-plus mr-2"></i>Enroll
                        </button>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-800 mb-2">No Courses Available</h3>
                    <p class="text-gray-500">There are currently no courses available for enrollment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Course Details Modal -->
<div id="courseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Course Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div id="modalContent" class="p-6">
            <!-- Course details will be loaded here -->
        </div>
    </div>
</div>

<!-- Enrollment Confirmation Modal -->
<div id="enrollModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirm Enrollment</h3>
            <p id="enrollMessage" class="text-gray-600 mb-4"></p>

            <!-- Password field -->
            <div id="passwordSection" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Password</label>
                <input type="password" id="coursePassword" placeholder="Enter course password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                <p class="text-sm text-gray-500 mt-1">This course requires a password to enroll</p>
            </div>

            <div class="flex space-x-3">
                <button onclick="closeEnrollModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button onclick="confirmEnrollment()" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4 modal">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Enrollment Successful!</h3>
            <p id="successMessage" class="text-gray-600 mb-6"></p>
            <button onclick="redirectToMyCourses()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 w-full">
                Go to My Courses
            </button>
        </div>
    </div>
</div>
</div>
@endsection

@section('scripts')
<script>
    let currentCourseId = '';

    // Course data
    const courseDetails = @json($courseDetails ?? []);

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

        // Filter cards based on seat availability
        cards.forEach(card => {
            const availableSeatsEl = card.querySelector('.text-2xl');
            const availableSeats = parseInt(availableSeatsEl?.textContent) || 0;
            const statusBadge = card.querySelector('.rounded-full');

            let showCard = false;

            if (status === 'all') {
                showCard = true;
            } else if (status === 'available') {
                showCard = availableSeats > 10;
            } else if (status === 'limited') {
                showCard = availableSeats > 0 && availableSeats <= 10;
            } else if (status === 'full') {
                showCard = availableSeats <= 0;
            }

            if (showCard) {
                card.style.display = 'block';
                card.classList.add('fade-in');
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Search functionality
    document.getElementById('searchInput')?.addEventListener('input', function(e) {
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

    // Department filter
    document.getElementById('departmentFilter')?.addEventListener('change', function(e) {
        const department = e.target.value;
        const cards = document.querySelectorAll('.course-card');

        cards.forEach(card => {
            if (!department || card.dataset.department === department) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Course actions
    function showCourseDetails(courseId) {
        const course = courseDetails[courseId];
        if (!course) {
            document.getElementById('modalContent').innerHTML = '<p class="text-gray-600">Course details not available.</p>';
        } else {
            document.getElementById('modalContent').innerHTML = `
                <div class="space-y-6">
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-2">${course.title}</h4>
                        <p class="text-gray-600">${course.course_code} • ${course.credits} Credits • ${course.instructor_name || 'Instructor TBA'}</p>
                    </div>
                    
                    <div>
                        <h5 class="font-medium text-gray-800 mb-2">Description</h5>
                        <p class="text-gray-600">${course.description || 'No description available.'}</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <h5 class="font-medium text-gray-800">Schedule</h5>
                            <p class="text-gray-600">${course.schedule || 'TBA'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-800">Room</h5>
                            <p class="text-gray-600">${course.room || 'TBA'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-800">Prerequisites</h5>
                            <p class="text-gray-600">${course.prerequisites || 'None'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-800">Capacity</h5>
                            <p class="text-gray-600">${course.max_capacity || 'TBA'} students</p>
                        </div>
                    </div>
                </div>
            `;
        }
        document.getElementById('courseModal').style.display = 'flex';
    }

    function enrollCourse(courseId) {
        currentCourseId = courseId;
        // Find the course card that contains this course ID
        const courseCards = document.querySelectorAll('.course-card');
        let courseTitle = 'this course';
        let hasPassword = false;

        courseCards.forEach(card => {
            const enrollButton = card.querySelector('button[onclick*="' + courseId + '"]');
            if (enrollButton) {
                courseTitle = card.querySelector('h3').textContent;
                // Check if course has password from data attribute
                hasPassword = card.dataset.hasPassword === 'true';
            }
        });

        document.getElementById('enrollMessage').textContent = `Are you sure you want to enroll in ${courseTitle}?`;

        // Show/hide password section based on course requirements
        const passwordSection = document.getElementById('passwordSection');
        if (hasPassword) {
            passwordSection.classList.remove('hidden');
            document.getElementById('coursePassword').value = '';
            document.getElementById('coursePassword').focus();
        } else {
            passwordSection.classList.add('hidden');
        }

        document.getElementById('enrollModal').style.display = 'flex';
    }

    let enrollmentInProgress = false; // Prevent duplicate requests

    function confirmEnrollment() {
        // Prevent duplicate submissions
        if (enrollmentInProgress) {
            console.log('Enrollment already in progress, ignoring duplicate request');
            return;
        }
        
        enrollmentInProgress = true;
        
        // Simulate enrollment process
        const button = document.querySelector('#enrollModal button:last-child');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enrolling...';
        button.disabled = true;

        // Get password if required
        const passwordField = document.getElementById('coursePassword');
        const password = passwordField.value;

        // Enhanced debug logging
        console.log('=== ENROLLMENT ATTEMPT START ===');
        console.log('Timestamp:', new Date().toISOString());
        console.log('Course ID:', currentCourseId);
        console.log('Password provided:', password ? 'YES' : 'NO');
        console.log('Password length:', password ? password.length : 0);
        console.log('Password field value:', password);
        console.log('CSRF Token:', '{{ csrf_token() }}');
        console.log('Current URL:', window.location.href);
        console.log('User Agent:', navigator.userAgent);
        
        const requestPayload = {
            password: password
        };
        console.log('Request payload:', requestPayload);

        // Use fetch API to submit enrollment
        fetch(`/courses/${currentCourseId}/enroll`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(requestPayload)
            })
            .then(response => {
                console.log('=== RESPONSE RECEIVED ===');
                console.log('Response status:', response.status);
                console.log('Response status text:', response.statusText);
                console.log('Response ok:', response.ok);
                console.log('Response type:', response.type);
                console.log('Response URL:', response.url);
                
                // Log all response headers
                const headers = {};
                response.headers.forEach((value, name) => {
                    headers[name] = value;
                });
                console.log('Response headers:', headers);
                
                return response.text().then(text => {
                    console.log('Raw response text:', text);
                    try {
                        const parsed = JSON.parse(text);
                        console.log('Parsed JSON response:', parsed);
                        return parsed;
                    } catch (e) {
                        console.error('JSON Parse Error:', e);
                        console.error('Response text that failed to parse:', text);
                        throw new Error('Invalid JSON response from server: ' + text.substring(0, 100));
                    }
                });
            })
            .then(data => {
                console.log('=== PROCESSING RESPONSE DATA ===');
                console.log('Response data:', data);
                console.log('Success flag:', data.success);
                console.log('Error field:', data.error);
                console.log('Message field:', data.message);
                
                if (data.success) {
                    console.log('SUCCESS: Enrollment successful');
                    console.log('Redirect URL:', data.redirect);
                    enrollmentInProgress = false; // Reset flag
                    // Close enrollment modal
                    closeEnrollModal();
                    // Show success modal
                    showSuccessModal(data.message, data.redirect);
                } else {
                    console.log('ERROR: Enrollment failed');
                    // Show error message
                    const errorMessage = data.error || data.message || 'Enrollment failed. Please try again.';
                    console.log('Error message to display:', errorMessage);
                    alert(errorMessage);
                    button.innerHTML = originalText;
                    button.disabled = false;
                    enrollmentInProgress = false; // Reset flag
                }
                console.log('=== ENROLLMENT ATTEMPT END ===');
            })
            .catch(error => {
                console.log('=== FETCH ERROR OCCURRED ===');
                console.error('Enrollment Error Details:', error);
                console.error('Error name:', error.name);
                console.error('Error message:', error.message);
                console.error('Error stack:', error.stack);
                alert('An error occurred: ' + error.message + '. Please check the console for details.');
                button.innerHTML = originalText;
                button.disabled = false;
                enrollmentInProgress = false; // Reset flag
                console.log('=== ENROLLMENT ATTEMPT END (ERROR) ===');
            });
    }

    function closeModal() {
        document.getElementById('courseModal').style.display = 'none';
    }

    function closeEnrollModal() {
        document.getElementById('enrollModal').style.display = 'none';
        document.getElementById('passwordSection').classList.add('hidden');
        document.getElementById('coursePassword').value = '';
        currentCourseId = '';
    }

    let redirectUrl = '';

    function showSuccessModal(message, redirect) {
        document.getElementById('successMessage').textContent = message;
        redirectUrl = redirect;
        document.getElementById('successModal').style.display = 'flex';
    }

    function redirectToMyCourses() {
        if (redirectUrl) {
            window.location.href = redirectUrl;
        } else {
            window.location.href = '/student/my-courses';
        }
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
@endsection