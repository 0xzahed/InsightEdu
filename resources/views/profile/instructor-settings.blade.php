@extends('layouts.dashboard')

@section('title', 'Instructor Profile Settings')

@section('header')
<div class="flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
        </div>
        <div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                Instructor Profile
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage your teaching profile and course settings</p>
        </div>
    </div>
    <div class="flex items-center space-x-3">
        <div class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">
            <i class="fas fa-user-tie mr-1"></i>
            Instructor
        </div>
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
                        <i class="fas fa-chalkboard-teacher text-white text-3xl"></i>
                    </div>
                    @endif
                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full border-4 border-white flex items-center justify-center">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->title ?? 'Dr.' }} {{ $user->first_name }} {{ $user->last_name }}</h1>
                    <p class="text-purple-100 text-lg mt-1">{{ $user->email }}</p>
                    <div class="flex items-center space-x-4 mt-3">
                        @if($user->employee_id)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-id-card mr-1"></i>
                            ID: {{ $user->employee_id }}
                        </span>
                        @endif
                        @if($user->department)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-building mr-1"></i>
                            {{ $user->department }}
                        </span>
                        @endif
                        @if($user->specialization)
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <i class="fas fa-graduation-cap mr-1"></i>
                            {{ $user->specialization }}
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
                    <button onclick="switchTab('professional')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-transparent font-semibold text-sm text-gray-500 hover:text-purple-600 hover:bg-gray-50 transition-all duration-300 whitespace-nowrap" data-tab="professional">
                        <i class="fas fa-briefcase mr-2"></i>
                        <span class="hidden sm:inline">Professional</span>
                    </button>
                    <button onclick="switchTab('teaching')" class="tab-button flex-1 py-4 px-4 text-center border-b-3 border-transparent font-semibold text-sm text-gray-500 hover:text-purple-600 hover:bg-gray-50 transition-all duration-300 whitespace-nowrap" data-tab="teaching">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>
                        <span class="hidden sm:inline">Teaching</span>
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
                        <div class="bg-gradient-to-br from-purple-50 via-indigo-50 to-blue-50 rounded-2xl p-8 border-2 border-purple-100 shadow-lg">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-camera text-white text-sm"></i>
                                </div>
                                Profile Photo
                            </h4>
                            <div class="flex items-center space-x-8">
                                <div class="relative group">
                                    @if($user->profile_photo)
                                    <img class="h-24 w-24 object-cover rounded-full border-4 border-white shadow-xl group-hover:border-purple-300 transition-all duration-300 ring-4 ring-purple-100 profile-photo-preview"
                                        src="{{ Storage::url($user->profile_photo) }}"
                                        alt="{{ $user->first_name }}">
                                    @else
                                    <div class="h-24 w-24 rounded-full bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center border-4 border-white shadow-xl group-hover:border-purple-300 transition-all duration-300 ring-4 ring-purple-100">
                                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                                    </div>
                                    @endif
                                    <div class="absolute inset-0 rounded-full bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <i class="fas fa-camera text-white text-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-bold text-gray-700 mb-3">
                                        Upload New Photo
                                    </label>
                                    <input type="file" name="profile_photo" accept="image/*" id="profile-photo-input"
                                        class="block w-full text-sm text-gray-500 
                                           file:mr-4 file:py-4 file:px-8 
                                           file:rounded-xl file:border-0 
                                           file:text-sm file:font-bold 
                                           file:bg-gradient-to-r file:from-purple-500 file:to-indigo-600 
                                           file:text-white file:shadow-lg 
                                           hover:file:from-purple-600 hover:file:to-indigo-700 
                                           file:transition-all file:duration-300 
                                           file:cursor-pointer">
                                    <p class="mt-3 text-xs text-gray-500 bg-white rounded-lg px-3 py-2 inline-block">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        JPG, PNG, GIF or WebP (max 5MB)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Basic Information Grid -->
                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 shadow-lg">
                            <h4 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                Basic Information
                            </h4>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Title/Prefix -->
                                <div class="space-y-2">
                                    <label for="title" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-user-tie text-purple-600 mr-2"></i>
                                        Title/Prefix
                                    </label>
                                    <select name="title" id="title"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium">
                                        <option value="">Select Title</option>
                                        <option value="Dr." {{ old('title', $user->title) == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                                        <option value="Prof." {{ old('title', $user->title) == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                                        <option value="Assoc. Prof." {{ old('title', $user->title) == 'Assoc. Prof.' ? 'selected' : '' }}>Assoc. Prof.</option>
                                        <option value="Asst. Prof." {{ old('title', $user->title) == 'Asst. Prof.' ? 'selected' : '' }}>Asst. Prof.</option>
                                        <option value="Mr." {{ old('title', $user->title) == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                                        <option value="Ms." {{ old('title', $user->title) == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                                        <option value="Mrs." {{ old('title', $user->title) == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                                    </select>
                                </div>

                                <!-- Employee ID -->
                                <div class="space-y-2">
                                    <label for="employee_id" class="flex items-center text-sm font-bold text-gray-700">
                                        <i class="fas fa-id-badge text-purple-600 mr-2"></i>
                                        Employee ID
                                    </label>
                                    <input type="text" name="employee_id" id="employee_id"
                                        value="{{ old('employee_id', $user->employee_id) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-gray-100 shadow-sm
                                           font-medium cursor-not-allowed"
                                        placeholder="Employee ID (Set during registration)"
                                        disabled readonly>
                                </div>
                            </div>

                            <!-- Name Fields (Protected - Cannot be edited) -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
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
                                    </label>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email', $user->email) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-gray-700 
                                           focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                           transition-all duration-300 bg-white shadow-sm
                                           hover:border-purple-300 font-medium"
                                        placeholder="instructor@diu.edu.bd" required>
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

                            <!-- Date of Birth and Gender -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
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
                                <div class="space-y-2">
                                    <label for="gender" class="flex items-center text-sm font-bold text-gray-700">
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
                        </div>

                        <!-- Bio/About -->
                        <div>
                            <label for="bio" class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-pen text-purple-600 mr-2"></i>
                                Bio/About
                            </label>
                            <textarea name="bio" id="bio" rows="4"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                   focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                   transition-all duration-200 bg-white shadow-sm resize-none"
                                placeholder="Tell us about yourself..."
                                maxlength="500">{{ old('bio', $user->bio) }}</textarea>
                            <div class="flex justify-between items-center mt-2">
                                <p class="text-xs text-gray-500">Brief description about yourself</p>
                                <span id="bio-count" class="text-xs text-gray-400">0/500</span>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="submit"
                                class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 
                                   text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl 
                                   transform hover:-translate-y-0.5 transition-all duration-200 
                                   focus:outline-none focus:ring-4 focus:ring-purple-300">
                                <i class="fas fa-save mr-2"></i>
                                Update Personal Information
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Professional Profile Tab -->
                <div id="professional-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Professional Profile</h3>
                        <p class="text-gray-600">Manage your academic and professional information</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Academic Information -->
                        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl p-6 border border-indigo-100">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-graduation-cap text-indigo-600 mr-2"></i>
                                Academic Information
                            </h4>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label for="department" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-building text-indigo-600 mr-2"></i>
                                        Department
                                    </label>
                                    <select name="department" id="department"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 
                                           transition-all duration-200 bg-white shadow-sm">
                                        <option value="">Select Department</option>
                                        <option value="Computer Science" {{ old('department', $user->department) == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                        <option value="Mathematics" {{ old('department', $user->department) == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                                        <option value="Physics" {{ old('department', $user->department) == 'Physics' ? 'selected' : '' }}>Physics</option>
                                        <option value="Chemistry" {{ old('department', $user->department) == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
                                        <option value="Biology" {{ old('department', $user->department) == 'Biology' ? 'selected' : '' }}>Biology</option>
                                        <option value="Engineering" {{ old('department', $user->department) == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                        <option value="Business" {{ old('department', $user->department) == 'Business' ? 'selected' : '' }}>Business</option>
                                        <option value="Other" {{ old('department', $user->department) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="designation" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-user-tie text-indigo-600 mr-2"></i>
                                        Designation
                                    </label>
                                    <input type="text" name="designation" id="designation"
                                        value="{{ old('designation', $user->designation) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="e.g., Assistant Professor">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="specialization" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-star text-indigo-600 mr-2"></i>
                                        Specialization
                                    </label>
                                    <input type="text" name="specialization" id="specialization"
                                        value="{{ old('specialization', $user->specialization) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="e.g., Machine Learning">
                                </div>
                                <div>
                                    <label for="office_location" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-map-marker-alt text-indigo-600 mr-2"></i>
                                        Office Location
                                    </label>
                                    <input type="text" name="office_location" id="office_location"
                                        value="{{ old('office_location', $user->office_location) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="e.g., Room 205, CS Building">
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="office_hours" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-clock text-indigo-600 mr-2"></i>
                                    Office Hours
                                </label>
                                <input type="text" name="office_hours" id="office_hours"
                                    value="{{ old('office_hours', $user->office_hours) }}"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                       focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 
                                       transition-all duration-200 bg-white shadow-sm"
                                    placeholder="e.g., Mon-Wed 10:00-12:00, Fri 2:00-4:00">
                            </div>
                        </div>

                        <!-- Research & Education -->
                        <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-xl p-6 border border-purple-100">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-flask text-purple-600 mr-2"></i>
                                Research & Education
                            </h4>

                            <div>
                                <label for="education" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-university text-purple-600 mr-2"></i>
                                    Education Background
                                </label>
                                <textarea name="education" id="education" rows="3"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                       focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                       transition-all duration-200 bg-white shadow-sm resize-none"
                                    placeholder="Ph.D. in Computer Science, University Name, Year...">{{ old('education', $user->education) }}</textarea>
                            </div>

                            <div class="mt-6">
                                <label for="research_interests" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-microscope text-purple-600 mr-2"></i>
                                    Research Interests
                                </label>
                                <textarea name="research_interests" id="research_interests" rows="3"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                       focus:border-purple-500 focus:ring-4 focus:ring-purple-100 
                                       transition-all duration-200 bg-white shadow-sm resize-none"
                                    placeholder="Artificial Intelligence, Natural Language Processing...">{{ old('research_interests', $user->research_interests) }}</textarea>
                            </div>
                        </div>

                        <!-- Professional Links -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-link text-blue-600 mr-2"></i>
                                Professional Links
                            </h4>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label for="website" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-globe text-blue-600 mr-2"></i>
                                        Personal Website
                                    </label>
                                    <input type="url" name="website" id="website"
                                        value="{{ old('website', $user->website) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-blue-500 focus:ring-4 focus:ring-blue-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="https://yourwebsite.com">
                                </div>
                                <div>
                                    <label for="linkedin" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fab fa-linkedin text-blue-600 mr-2"></i>
                                        LinkedIn Profile
                                    </label>
                                    <input type="url" name="linkedin" id="linkedin"
                                        value="{{ old('linkedin', $user->linkedin) }}"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-blue-500 focus:ring-4 focus:ring-blue-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="https://linkedin.com/in/yourprofile">
                                </div>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="submit"
                                class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 
                                   text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl 
                                   transform hover:-translate-y-0.5 transition-all duration-200 
                                   focus:outline-none focus:ring-4 focus:ring-indigo-300">
                                <i class="fas fa-save mr-2"></i>
                                Update Professional Profile
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Teaching Preferences Tab -->
                <div id="teaching-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Teaching Preferences</h3>
                        <p class="text-gray-600">Configure your teaching methodology and course preferences</p>
                    </div>

                    <form action="{{ route('profile.preferences') }}" method="POST" class="space-y-8">
                        @csrf
                        @php $preferences = $user->preferences ?? []; @endphp

                        <!-- Teaching Style -->
                        <div class="bg-gradient-to-br from-green-50 to-blue-50 rounded-xl p-6 border border-green-100">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-chalkboard text-green-600 mr-2"></i>
                                Teaching Style
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="flex items-center p-4 bg-white rounded-lg border-2 border-gray-200 hover:border-green-300 cursor-pointer transition-all duration-200">
                                    <input type="checkbox" name="teaching_style[]" value="interactive"
                                        class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                        {{ in_array('interactive', $preferences['teaching_style'] ?? []) ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Interactive Learning</span>
                                        <p class="text-xs text-gray-500">Encourage student participation</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 bg-white rounded-lg border-2 border-gray-200 hover:border-green-300 cursor-pointer transition-all duration-200">
                                    <input type="checkbox" name="teaching_style[]" value="project_based"
                                        class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                        {{ in_array('project_based', $preferences['teaching_style'] ?? []) ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Project-Based</span>
                                        <p class="text-xs text-gray-500">Hands-on practical approach</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 bg-white rounded-lg border-2 border-gray-200 hover:border-green-300 cursor-pointer transition-all duration-200">
                                    <input type="checkbox" name="teaching_style[]" value="theoretical"
                                        class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                        {{ in_array('theoretical', $preferences['teaching_style'] ?? []) ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Theoretical Focus</span>
                                        <p class="text-xs text-gray-500">Emphasis on concepts</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 bg-white rounded-lg border-2 border-gray-200 hover:border-green-300 cursor-pointer transition-all duration-200">
                                    <input type="checkbox" name="teaching_style[]" value="blended"
                                        class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                        {{ in_array('blended', $preferences['teaching_style'] ?? []) ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Blended Learning</span>
                                        <p class="text-xs text-gray-500">Online and offline mix</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Course Preferences -->
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-cog text-purple-600 mr-2"></i>
                                Course Management
                            </h4>

                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Allow Late Submissions</span>
                                        <p class="text-xs text-gray-500">Accept assignments after deadline with penalty</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="allow_late_submissions" value="1" class="sr-only peer"
                                            {{ ($preferences['allow_late_submissions'] ?? false) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Email Notifications</span>
                                        <p class="text-xs text-gray-500">Receive email updates for course activities</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="email_notifications" value="1" class="sr-only peer"
                                            {{ ($preferences['email_notifications'] ?? true) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Auto Grade Simple Quizzes</span>
                                        <p class="text-xs text-gray-500">Automatically grade multiple choice questions</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="auto_grade" value="1" class="sr-only peer"
                                            {{ ($preferences['auto_grade'] ?? true) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="submit"
                                class="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 
                                   text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl 
                                   transform hover:-translate-y-0.5 transition-all duration-200 
                                   focus:outline-none focus:ring-4 focus:ring-green-300">
                                <i class="fas fa-save mr-2"></i>
                                Save Teaching Preferences
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Tab -->
                <div id="security-tab" class="tab-content hidden">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Security Settings</h3>
                        <p class="text-gray-600">Manage your account security and password</p>
                    </div>

                    <!-- Change Password -->
                    <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-6 border border-red-100 mb-8">
                        <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-lock text-red-600 mr-2"></i>
                            Change Password
                        </h4>

                        <form action="{{ route('profile.password') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-key text-red-600 mr-2"></i>
                                    Current Password
                                </label>
                                <input type="password" name="current_password" id="current_password"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                       focus:border-red-500 focus:ring-4 focus:ring-red-100 
                                       transition-all duration-200 bg-white shadow-sm"
                                    placeholder="Enter current password" required>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-lock text-red-600 mr-2"></i>
                                        New Password
                                    </label>
                                    <input type="password" name="password" id="password"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-red-500 focus:ring-4 focus:ring-red-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="Enter new password" required>
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">
                                        <i class="fas fa-lock text-red-600 mr-2"></i>
                                        Confirm Password
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-700 
                                           focus:border-red-500 focus:ring-4 focus:ring-red-100 
                                           transition-all duration-200 bg-white shadow-sm"
                                        placeholder="Confirm new password" required>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="bg-gradient-to-r from-red-600 to-pink-600 hover:from-red-700 hover:to-pink-700 
                                       text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl 
                                       transform hover:-translate-y-0.5 transition-all duration-200 
                                       focus:outline-none focus:ring-4 focus:ring-red-300">
                                    <i class="fas fa-save mr-2"></i>
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Two-Factor Authentication -->
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-100">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-shield-alt text-yellow-600 mr-2"></i>
                            Two-Factor Authentication
                        </h4>
                        <p class="text-gray-600 mb-6">Add an extra layer of security to your account</p>

                        <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                            <div>
                                <span class="text-sm font-medium text-gray-900">Enable Two-Factor Authentication</span>
                                <p class="text-xs text-gray-500">Secure your account with SMS or authenticator app</p>
                            </div>
                            <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                <i class="fas fa-cog mr-1"></i>
                                Setup 2FA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Tab Switching and Enhancements -->
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });

            // Remove active styles from all tabs
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => {
                button.classList.remove('border-purple-500', 'text-purple-600', 'bg-white');
                button.classList.add('border-transparent', 'text-gray-500');
            });

            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active styles to selected tab
            const activeButton = document.querySelector(`[data-tab="${tabName}"]`);
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            activeButton.classList.add('border-purple-500', 'text-purple-600', 'bg-white');
        }

        // Character counter for bio
        document.addEventListener('DOMContentLoaded', function() {
            const bioTextarea = document.getElementById('bio');
            const bioCount = document.getElementById('bio-count');

            if (bioTextarea && bioCount) {
                function updateCount() {
                    const count = bioTextarea.value.length;
                    bioCount.textContent = count + '/500';

                    if (count > 450) {
                        bioCount.classList.add('text-red-500');
                        bioCount.classList.remove('text-gray-400');
                    } else {
                        bioCount.classList.remove('text-red-500');
                        bioCount.classList.add('text-gray-400');
                    }
                }

                bioTextarea.addEventListener('input', updateCount);
                updateCount(); // Initial count
            }

            // Profile photo preview
            const photoInput = document.getElementById('profile-photo-input');
            if (photoInput) {
                photoInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.querySelector('.profile-photo-preview');
                            if (img) {
                                img.src = e.target.result;
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</div>
</div>
@endsection