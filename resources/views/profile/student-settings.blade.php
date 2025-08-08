@extends('layouts.dashboard')

@section('title', 'Student Profile Settings')

@section('header')
<div class="flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-graduate text-white text-xl"></i>
        </div>
        <div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                Student Profile
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage your academic profile and preferences</p>
        </div>
    </div>
    <div class="flex items-center space-x-3">
        <div class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">
            <i class="fas fa-user-graduate mr-1"></i>
            Student
        </div>
        @if($user->student_id)
        <div class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
            ID: {{ $user->student_id }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-purple-50 to-indigo-50">
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Beautiful Header Card -->
        <div class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 rounded-2xl p-8 mb-8 text-white shadow-2xl border border-purple-200">
            <div class="flex items-center space-x-6">
                <div class="relative">
                    @if($user->profile_photo)
                    <img class="h-24 w-24 object-cover rounded-full border-4 border-white shadow-lg"
                        src="{{ Storage::url($user->profile_photo) }}"
                        alt="{{ $user->first_name }}">
                    @else
                    <div class="h-24 w-24 rounded-full bg-white bg-opacity-20 flex items-center justify-center border-4 border-white shadow-lg">
                        <i class="fas fa-user-graduate text-white text-3xl"></i>
                    </div>
                    @endif
                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full border-4 border-white flex items-center justify-center">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->first_name }} {{ $user->last_name }}</h1>
                    <p class="text-purple-100 text-lg mt-1">{{ $user->email }}</p>
                    <div class="flex items-center space-x-4 mt-3">
                        @if($user->student_id)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-id-card mr-1"></i>
                            ID: {{ $user->student_id }}
                        </span>
                        @endif
                        @if($user->department)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-building mr-1"></i>
                            {{ $user->department }}
                        </span>
                        @endif
                        @if($user->year_of_study)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Year {{ $user->year_of_study }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <!-- Enhanced Tab Navigation -->
            <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-slate-100">
                <nav class="flex space-x-0 overflow-x-auto" aria-label="Tabs">
                    <button onclick="switchTab('personal')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-purple-500 font-semibold text-sm text-purple-600 bg-white whitespace-nowrap shadow-sm" data-tab="personal">
                        <i class="fas fa-user mr-2"></i>
                        <span class="hidden sm:inline">Personal</span>
                    </button>
                    <button onclick="switchTab('academic')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-transparent font-semibold text-sm text-gray-500 hover:text-purple-600 hover:bg-gray-50 transition-all duration-300 whitespace-nowrap" data-tab="academic">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        <span class="hidden sm:inline">Academic</span>
                    </button>
                    <button onclick="switchTab('preferences')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-transparent font-semibold text-sm text-gray-500 hover:text-purple-600 hover:bg-gray-50 transition-all duration-300 whitespace-nowrap" data-tab="preferences">
                        <i class="fas fa-cog mr-2"></i>
                        <span class="hidden sm:inline">Preferences</span>
                    </button>
                    <button onclick="switchTab('security')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-transparent font-semibold text-sm text-gray-500 hover:text-purple-600 hover:bg-gray-50 transition-all duration-300 whitespace-nowrap" data-tab="security">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <span class="hidden sm:inline">Security</span>
                    </button>
                </nav>
            </div>

            <div class="p-8 bg-gradient-to-br from-white to-gray-50">
                <!-- Personal Information Tab -->
                <div id="personal-tab" class="tab-content">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Personal Information</h3>
                        <p class="text-gray-600">Update your personal details and profile photo</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Profile Photo Section -->
                        <div class="bg-gradient-to-br from-purple-50 via-indigo-50 to-blue-50 rounded-2xl p-8 border border-purple-200">
                            <div class="flex items-center space-x-8">
                                <div class="relative">
                                    @if($user->profile_photo)
                                    <img id="profilePhotoPreview" class="h-32 w-32 object-cover rounded-full border-4 border-white shadow-xl"
                                        src="{{ Storage::url($user->profile_photo) }}" alt="Profile Photo">
                                    @else
                                    <div id="profilePhotoPreview" class="h-32 w-32 rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center border-4 border-white shadow-xl">
                                        <i class="fas fa-user-graduate text-white text-4xl"></i>
                                    </div>
                                    @endif
                                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-lg">
                                        <i class="fas fa-camera text-white text-sm"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">Profile Photo</h4>
                                    <p class="text-gray-600 mb-4">Upload a professional photo. JPG, PNG, GIF or WebP (max 5MB)</p>
                                    <div class="flex items-center space-x-4">
                                        <label for="profile_photo" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 cursor-pointer transform hover:scale-105 shadow-lg">
                                            <i class="fas fa-upload mr-2"></i>
                                            Choose Photo
                                        </label>
                                        <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">
                                        @if($user->profile_photo)
                                        <button type="button" onclick="removePhoto()" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                            <i class="fas fa-trash mr-2"></i>
                                            Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 shadow-xl border border-purple-100">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-user text-purple-600 mr-3"></i>
                                Basic Information
                            </h4>

                            <!-- Name Fields (Protected - Cannot be edited) -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label for="first_name" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-user text-purple-600 mr-2"></i>
                                        First Name
                                        <span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Protected</span>
                                    </label>
                                    <input type="text" name="first_name" id="first_name"
                                        value="{{ $user->first_name }}"
                                        class="w-full border-2 border-gray-300 rounded-xl px-4 py-4 text-gray-500 
                                           bg-gray-100 cursor-not-allowed font-medium"
                                        placeholder="Abu" readonly disabled>
                                    <p class="text-xs text-gray-500">This field cannot be changed after registration</p>
                                </div>
                                <div class="space-y-2">
                                    <label for="last_name" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-user text-purple-600 mr-2"></i>
                                        Last Name
                                        <span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Protected</span>
                                    </label>
                                    <input type="text" name="last_name" id="last_name"
                                        value="{{ $user->last_name }}"
                                        class="w-full border-2 border-gray-300 rounded-xl px-4 py-4 text-gray-500 
                                           bg-gray-100 cursor-not-allowed font-medium"
                                        placeholder="Zahed" readonly disabled>
                                    <p class="text-xs text-gray-500">This field cannot be changed after registration</p>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                                <div class="space-y-2">
                                    <label for="email" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-envelope text-purple-600 mr-2"></i>
                                        Email Address
                                        <span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Protected</span>
                                    </label>
                                    <input type="email" name="email" id="email"
                                        value="{{ $user->email }}"
                                        class="w-full border-2 border-gray-300 rounded-xl px-4 py-4 text-gray-500 
                                           bg-gray-100 cursor-not-allowed font-medium"
                                        placeholder="abu15-4716@diu.edu.bd" readonly disabled>
                                    <p class="text-xs text-gray-500">This field cannot be changed after registration</p>
                                </div>
                                <div class="space-y-2">
                                    <label for="phone" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-phone text-purple-600 mr-2"></i>
                                        Phone Number
                                    </label>
                                    <input type="text" name="phone" id="phone"
                                        value="{{ old('phone', $user->phone) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="Enter phone number">
                                </div>
                            </div>

                            <!-- Student ID and Date of Birth -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                                <div class="space-y-2">
                                    <label for="student_id" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-id-card text-purple-600 mr-2"></i>
                                        Student ID
                                        <span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Protected</span>
                                    </label>
                                    <input type="text" name="student_id" id="student_id"
                                        value="{{ $user->student_id }}"
                                        class="w-full border-2 border-gray-300 rounded-xl px-4 py-4 text-gray-500 
                                           bg-gray-100 cursor-not-allowed font-medium"
                                        placeholder="Enter student ID" readonly disabled>
                                    <p class="text-xs text-gray-500">This field cannot be changed after registration</p>
                                </div>
                                <div class="space-y-2">
                                    <label for="date_of_birth" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-calendar text-purple-600 mr-2"></i>
                                        Date of Birth
                                    </label>
                                    <input type="date" name="date_of_birth" id="date_of_birth"
                                        value="{{ old('date_of_birth', $user->date_of_birth) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium">
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="mt-8">
                                <label for="gender" class="flex items-center text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-user-circle text-purple-600 mr-2"></i>
                                    Gender
                                </label>
                                <select name="gender" id="gender"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                       focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                       transition-all duration-300 bg-white shadow-sm
                                       hover:border-purple-300 font-medium">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Bio/About -->
                        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 shadow-xl border border-purple-100">
                            <label for="bio" class="block text-sm font-bold text-gray-700 mb-4">
                                <i class="fas fa-pen text-purple-600 mr-2"></i>
                                Bio/About
                            </label>
                            <textarea name="bio" id="bio" rows="4"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                   focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                   transition-all duration-200 bg-white shadow-sm resize-none"
                                placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-xl">
                                <i class="fas fa-save mr-2"></i>
                                Update Personal Information
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Academic Information Tab -->
                <div id="academic-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Academic Information</h3>
                        <p class="text-gray-600">Update your academic details and study information</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Academic Details -->
                        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 shadow-xl border border-purple-100">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-graduation-cap text-purple-600 mr-3"></i>
                                Academic Details
                            </h4>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label for="department" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-building text-purple-600 mr-2"></i>
                                        Department
                                    </label>
                                    <input type="text" name="department" id="department"
                                        value="{{ old('department', $user->department) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="Enter department">
                                </div>
                                <div class="space-y-2">
                                    <label for="year_of_study" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>
                                        Year of Study
                                    </label>
                                    <select name="year_of_study" id="year_of_study"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium">
                                        <option value="">Select Year</option>
                                        <option value="1" {{ old('year_of_study', $user->year_of_study) == '1' ? 'selected' : '' }}>1st Year</option>
                                        <option value="2" {{ old('year_of_study', $user->year_of_study) == '2' ? 'selected' : '' }}>2nd Year</option>
                                        <option value="3" {{ old('year_of_study', $user->year_of_study) == '3' ? 'selected' : '' }}>3rd Year</option>
                                        <option value="4" {{ old('year_of_study', $user->year_of_study) == '4' ? 'selected' : '' }}>4th Year</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-xl">
                                <i class="fas fa-save mr-2"></i>
                                Update Academic Information
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Preferences Tab -->
                <div id="preferences-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Preferences</h3>
                        <p class="text-gray-600">Customize your experience and notification settings</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Notification Settings -->
                        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 shadow-xl border border-purple-100">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-bell text-purple-600 mr-3"></i>
                                Notification Preferences
                            </h4>

                            <div class="space-y-6">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h5 class="font-semibold text-gray-900">Email Notifications</h5>
                                        <p class="text-sm text-gray-600">Receive updates via email</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="email_notifications" class="sr-only peer" {{ $user->email_notifications ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <h5 class="font-semibold text-gray-900">Assignment Reminders</h5>
                                        <p class="text-sm text-gray-600">Get reminded about upcoming assignments</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="assignment_reminders" class="sr-only peer" {{ $user->assignment_reminders ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-xl">
                                <i class="fas fa-save mr-2"></i>
                                Update Preferences
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Tab -->
                <div id="security-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Security Settings</h3>
                        <p class="text-gray-600">Manage your password and security preferences</p>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Change Password -->
                        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 shadow-xl border border-purple-100">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-lock text-purple-600 mr-3"></i>
                                Change Password
                            </h4>

                            <div class="space-y-6">
                                <div class="space-y-2">
                                    <label for="current_password" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-key text-purple-600 mr-2"></i>
                                        Current Password
                                    </label>
                                    <input type="password" name="current_password" id="current_password"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="Enter current password" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="password" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-lock text-purple-600 mr-2"></i>
                                        New Password
                                    </label>
                                    <input type="password" name="password" id="password"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="Enter new password" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="password_confirmation" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-lock text-purple-600 mr-2"></i>
                                        Confirm New Password
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="Confirm new password" required>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-xl">
                                <i class="fas fa-key mr-2"></i>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentTab = 'personal';

    function switchTab(tabName) {
        currentTab = tabName;

        // Hide all tab contents
        const tabs = ['personal', 'academic', 'preferences', 'security'];
        tabs.forEach(tab => {
            const tabContent = document.getElementById(tab + '-tab');
            if (tabContent) {
                tabContent.classList.add('hidden');
            }
        });

        // Remove active class from all buttons
        const tabButtons = document.querySelectorAll('.tab-button');
        tabButtons.forEach(button => {
            button.classList.remove('border-purple-500', 'text-purple-600', 'bg-white');
            button.classList.add('border-transparent', 'text-gray-500');
        });

        // Show selected tab content
        const selectedTab = document.getElementById(tabName + '-tab');
        if (selectedTab) {
            selectedTab.classList.remove('hidden');
        }

        // Add active class to selected button
        const activeButton = document.querySelector(`[data-tab="${tabName}"]`);
        if (activeButton) {
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            activeButton.classList.add('border-purple-500', 'text-purple-600', 'bg-white');
        }
    }

    // Profile photo preview
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('profile_photo');
        if (photoInput) {
            photoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    // Check file size (5MB = 5 * 1024 * 1024 bytes)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File size must be less than 5MB');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('profilePhotoPreview');
                        if (preview) {
                            if (preview.tagName === 'IMG') {
                                preview.src = e.target.result;
                            } else {
                                // Replace div with img
                                const img = document.createElement('img');
                                img.id = 'profilePhotoPreview';
                                img.className = 'h-32 w-32 object-cover rounded-full border-4 border-white shadow-xl';
                                img.src = e.target.result;
                                img.alt = 'Profile Photo';
                                preview.parentNode.replaceChild(img, preview);
                            }
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    function removePhoto() {
        // Add remove photo functionality
        if (confirm('Are you sure you want to remove your profile photo?')) {
            // You can implement the remove photo logic here
            location.reload();
        }
    }
</script>
@endsection