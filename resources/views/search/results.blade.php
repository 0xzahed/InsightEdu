@extends('layouts.dashboard')

@section('title', 'Search Results - InsightEdu')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Search Results</h1>
        @if($query)
        <p class="text-gray-600 mt-2">Results for "<strong>{{ $query }}</strong>"</p>
        @endif
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-lg shadow card-hover p-6 mb-8">
        <form action="{{ route('search') }}" method="GET">
            <div class="flex">
                <input type="text" name="q" value="{{ $query }}" placeholder="Search for courses, assignments, or resources..."
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-r-lg transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>
    </div>

    @if($query && strlen($query) >= 2)
    <!-- Results Tabs -->
    <div class="mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8">
                <button onclick="showTab('all')" class="search-tab active px-4 py-2 text-sm font-medium border-b-2 border-purple-500 text-purple-600" id="all-tab">
                    All Results
                </button>
                <button onclick="showTab('courses')" class="search-tab px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900" id="courses-tab">
                    Courses ({{ count($results['courses'] ?? []) }})
                </button>
                <button onclick="showTab('assignments')" class="search-tab px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900" id="assignments-tab">
                    Assignments ({{ count($results['assignments'] ?? []) }})
                </button>
                <button onclick="showTab('materials')" class="search-tab px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900" id="materials-tab">
                    Materials ({{ count($results['materials'] ?? []) }})
                </button>
            </nav>
        </div>
    </div>

    <!-- All Results Tab -->
    <div id="all-content" class="tab-content">
        <!-- Courses Section -->
        @if(isset($results['courses']) && count($results['courses']) > 0)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Courses</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($results['courses'] as $course)
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-graduation-cap text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $course->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $course->course_code }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 100) }}</p>
                    <a href="{{ route('course.details', $course->id) }}" class="text-purple-600 hover:text-purple-800 font-medium">
                        View Course →
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Assignments Section -->
        @if(isset($results['assignments']) && count($results['assignments']) > 0)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Assignments</h3>
            <div class="space-y-4">
                @foreach($results['assignments'] as $assignment)
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-tasks text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $assignment->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $assignment->course->title ?? 'Unknown Course' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Due: {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mt-4">{{ Str::limit($assignment->description, 150) }}</p>
                    <div class="mt-4">
                        <a href="{{ route('assignments.show', $assignment->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            View Assignment →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Materials Section -->
        @if(isset($results['materials']) && count($results['materials']) > 0)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Materials</h3>
            <div class="space-y-4">
                @foreach($results['materials'] as $material)
                <div class="bg-white rounded-lg shadow card-hover p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-file text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $material->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $material->course->title ?? 'Unknown Course' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">{{ $material->file_type ?? 'Document' }}</p>
                        </div>
                    </div>
                    @if($material->description)
                    <p class="text-gray-600 text-sm mt-4">{{ Str::limit($material->description, 150) }}</p>
                    @endif
                    <div class="mt-4">
                        <button class="text-green-600 hover:text-green-800 font-medium">
                            Download Material →
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Individual Tab Contents -->
    <div id="courses-content" class="tab-content hidden">
        @if(isset($results['courses']) && count($results['courses']) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($results['courses'] as $course)
            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-graduation-cap text-purple-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $course->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $course->course_code }}</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 100) }}</p>
                <a href="{{ route('course.details', $course->id) }}" class="text-purple-600 hover:text-purple-800 font-medium">
                    View Course →
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No courses found for "{{ $query }}"</p>
        </div>
        @endif
    </div>

    <div id="assignments-content" class="tab-content hidden">
        @if(isset($results['assignments']) && count($results['assignments']) > 0)
        <div class="space-y-4">
            @foreach($results['assignments'] as $assignment)
            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-tasks text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $assignment->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $assignment->course->title ?? 'Unknown Course' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Due: {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }}</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mt-4">{{ Str::limit($assignment->description, 150) }}</p>
                <div class="mt-4">
                    <a href="{{ route('assignments.show', $assignment->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View Assignment →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No assignments found for "{{ $query }}"</p>
        </div>
        @endif
    </div>

    <div id="materials-content" class="tab-content hidden">
        @if(isset($results['materials']) && count($results['materials']) > 0)
        <div class="space-y-4">
            @foreach($results['materials'] as $material)
            <div class="bg-white rounded-lg shadow card-hover p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-file text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $material->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $material->course->title ?? 'Unknown Course' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">{{ $material->file_type ?? 'Document' }}</p>
                    </div>
                </div>
                @if($material->description)
                <p class="text-gray-600 text-sm mt-4">{{ Str::limit($material->description, 150) }}</p>
                @endif
                <div class="mt-4">
                    <button class="text-green-600 hover:text-green-800 font-medium">
                        Download Material →
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No materials found for "{{ $query }}"</p>
        </div>
        @endif
    </div>

    @if((!isset($results['courses']) || count($results['courses']) == 0) &&
    (!isset($results['assignments']) || count($results['assignments']) == 0) &&
    (!isset($results['materials']) || count($results['materials']) == 0))
    <div class="text-center py-12">
        <i class="fas fa-search text-6xl text-gray-400 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No results found</h3>
        <p class="text-gray-600 mb-6">We couldn't find anything matching "{{ $query }}"</p>
        <div class="space-y-2 text-sm text-gray-500">
            <p>Try searching for:</p>
            <ul class="list-disc list-inside space-y-1">
                <li>Course names or codes</li>
                <li>Assignment titles</li>
                <li>Course materials</li>
                <li>Different keywords</li>
            </ul>
        </div>
    </div>
    @endif
    @else
    <div class="text-center py-12">
        <i class="fas fa-search text-6xl text-gray-400 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Start your search</h3>
        <p class="text-gray-600">Enter a search term to find courses, assignments, and materials</p>
    </div>
    @endif
</div>

<script>
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Remove active class from all tabs
        document.querySelectorAll('.search-tab').forEach(tab => {
            tab.classList.remove('active', 'border-purple-500', 'text-purple-600');
            tab.classList.add('text-gray-600', 'hover:text-gray-900');
        });

        // Show selected tab content
        document.getElementById(tabName + '-content').classList.remove('hidden');

        // Add active class to selected tab
        const activeTab = document.getElementById(tabName + '-tab');
        activeTab.classList.add('active', 'border-purple-500', 'text-purple-600');
        activeTab.classList.remove('text-gray-600', 'hover:text-gray-900');
    }
</script>
@endsection