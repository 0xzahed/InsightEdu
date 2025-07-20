@extends('layouts.dashboard')

@section('title', 'Profile Settings - InsightEdu')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profile Settings</h1>
                <p class="text-gray-600 mt-2">Manage your account settings and preferences</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="bg-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-100 text-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-700 px-3 py-1 rounded-full text-sm font-medium">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Profile Tabs -->
    <div class="mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8">
                <button onclick="showTab('personal')" class="profile-tab active px-4 py-2 rounded-t-lg text-sm font-medium" id="personal-tab">
                    <i class="fas fa-user mr-2"></i>Personal Information
                </button>
                <button onclick="showTab('security')" class="profile-tab px-4 py-2 rounded-t-lg text-sm font-medium text-gray-600 hover:text-gray-900" id="security-tab">
                    <i class="fas fa-shield-alt mr-2"></i>Security
                </button>
                <button onclick="showTab('preferences')" class="profile-tab px-4 py-2 rounded-t-lg text-sm font-medium text-gray-600 hover:text-gray-900" id="preferences-tab">
                    <i class="fas fa-cog mr-2"></i>Preferences
                </button>
                @if(Auth::user()->role === 'instructor')
                <button onclick="showTab('course-settings')" class="profile-tab px-4 py-2 rounded-t-lg text-sm font-medium text-gray-600 hover:text-gray-900" id="course-settings-tab">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>Course Settings
                </button>
                @endif
            </nav>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile Photo -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow card-hover p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Profile Photo</h3>
                <div class="text-center">
                    <div class="inline-block relative">
                        <div class="w-32 h-32 bg-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name, 0, 1)) }}
                        </div>
                        <button class="absolute bottom-0 right-0 bg-white rounded-full p-2 shadow-lg hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-camera text-gray-600"></i>
                        </button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Upload a new profile photo</p>
                    <input type="file" id="profile-photo" class="hidden" accept="image/*">
                    <button onclick="document.getElementById('profile-photo').click()" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300">
                        Choose Photo
                    </button>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow card-hover p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    @if(Auth::user()->role === 'instructor')
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Courses</span>
                        <span class="font-semibold text-purple-600">{{ Auth::user()->courses->count() ?? '5' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Students</span>
                        <span class="font-semibold text-purple-600">{{ '128' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Assignments</span>
                        <span class="font-semibold text-purple-600">{{ '24' }}</span>
                    </div>
                    @else
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Enrolled Courses</span>
                        <span class="font-semibold text-indigo-600">{{ '6' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Completed Assignments</span>
                        <span class="font-semibold text-indigo-600">{{ '18' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Average Grade</span>
                        <span class="font-semibold text-indigo-600">{{ 'A-' }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Forms -->
        <div class="lg:col-span-2">
            <!-- Personal Information Tab -->
            <div id="personal-content" class="tab-content">
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Personal Information</h3>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" name="first_name" value="{{ Auth::user()->first_name }}"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" name="last_name" value="{{ Auth::user()->last_name }}"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="phone" value="{{ Auth::user()->phone ?? '' }}"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                <select name="department" class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">
                                    <option value="Computer Science" {{ (Auth::user()->department ?? '') === 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                    <option value="Information Technology" {{ (Auth::user()->department ?? '') === 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                    <option value="Software Engineering" {{ (Auth::user()->department ?? '') === 'Software Engineering' ? 'selected' : '' }}>Software Engineering</option>
                                    <option value="Data Science" {{ (Auth::user()->department ?? '') === 'Data Science' ? 'selected' : '' }}>Data Science</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                                <textarea name="bio" rows="4" placeholder="Tell us about yourself..."
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{ Auth::user()->role === 'instructor' ? 'purple' : 'indigo' }}-500 focus:border-transparent">{{ Auth::user()->bio ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="save-btn px-6 py-3 text-white rounded-lg font-medium">
                                <i class="fas fa-save mr-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="security-content" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Change Password</h3>
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                                <input type="password" name="current_password"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                <input type="password" name="password"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                                <input type="password" name="password_confirmation"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 px-6 py-3 text-white rounded-lg font-medium transition-all duration-300">
                                <i class="fas fa-key mr-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Two-Factor Authentication -->
                <div class="bg-white rounded-lg shadow card-hover p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Two-Factor Authentication</h3>
                    <p class="text-gray-600 mb-4">Add an extra layer of security to your account</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Enable 2FA</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Preferences Tab -->
            <div id="preferences-content" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Notification Preferences</h3>
                    <form action="{{ route('profile.preferences.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Email Notifications</h4>
                                    <p class="text-sm text-gray-600">Receive email updates about your courses</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="email_notifications" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Push Notifications</h4>
                                    <p class="text-sm text-gray-600">Receive push notifications on your devices</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="push_notifications" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Assignment Reminders</h4>
                                    <p class="text-sm text-gray-600">Get reminded about upcoming deadlines</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="assignment_reminders" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="save-btn px-6 py-3 text-white rounded-lg font-medium">
                                <i class="fas fa-save mr-2"></i>Save Preferences
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Theme Settings -->
                <div class="bg-white rounded-lg shadow card-hover p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Appearance</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Theme</label>
                            <select class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg">
                                <option>Light Mode</option>
                                <option>Dark Mode</option>
                                <option>Auto (System)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                            <select class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg">
                                <option>English</option>
                                <option>Bangla</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Settings Tab (Instructor Only) -->
            @if(Auth::user()->role === 'instructor')
            <div id="course-settings-content" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Default Course Settings</h3>
                    <form action="{{ route('profile.course-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Default Assignment Duration (Days)</label>
                                <input type="number" name="default_assignment_duration" value="7" min="1" max="30"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Default Exam Duration (Minutes)</label>
                                <input type="number" name="default_exam_duration" value="90" min="30" max="300"
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Grading Scale</label>
                                <select name="grading_scale" class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg">
                                    <option>A-F Scale</option>
                                    <option>Percentage</option>
                                    <option>Points</option>
                                </select>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Auto-publish Grades</h4>
                                    <p class="text-sm text-gray-600">Automatically publish grades when graded</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="auto_publish_grades" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="save-btn px-6 py-3 text-white rounded-lg font-medium">
                                <i class="fas fa-save mr-2"></i>Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
</div>

<!-- Include Scripts -->
@include('components.dashboard-scripts')
@include('components.notification-popup')

<script>
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Remove active class from all tabs
        document.querySelectorAll('.profile-tab').forEach(tab => {
            tab.classList.remove('active');
            tab.classList.add('text-gray-600', 'hover:text-gray-900');
            tab.classList.remove('text-white');
        });

        // Show selected tab content
        document.getElementById(tabName + '-content').classList.remove('hidden');

        // Add active class to selected tab
        const activeTab = document.getElementById(tabName + '-tab');
        activeTab.classList.add('active');
        activeTab.classList.remove('text-gray-600', 'hover:text-gray-900');
        activeTab.classList.add('text-white');
    }

    // File upload preview
    document.getElementById('profile-photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Here you would update the profile photo preview
                console.log('Photo selected:', file.name);
                showNotification('Photo selected successfully!', 'success');
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submissions with loading states
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            }
        });
    });
</script>
</div>

<style>
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .profile-tab {
        transition: all 0.3s ease;
    }

    .profile-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .form-input {
        transition: all 0.3s ease;
    }

    .form-input:focus {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .save-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        transition: all 0.3s ease;
    }

    .save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
</style>
@endsection