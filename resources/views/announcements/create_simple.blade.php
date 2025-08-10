@extends('layouts.dashboard')

@section('title', 'Create Announcement')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-4xl">
	<!-- Page Header -->
	<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
		<div class="flex items-center justify-between">
			<div>
				<h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Create Announcement</h1>
				<p class="text-gray-600">Share important updates with your students</p>
			</div>
			<a href="{{ route('announcements.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Back</a>
		</div>
	</div>

	@if(session('success'))
	<div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
		<div class="flex">
			<div class="flex-shrink-0">
				<i class="fas fa-check-circle text-green-400"></i>
			</div>
			<div class="ml-3">
				<p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
			</div>
		</div>
	</div>
	@endif

	@if ($errors->any())
	<div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
		<p class="text-sm font-medium text-red-800">Please fix the errors below.</p>
	</div>
	@endif

	<!-- Form Card -->
	<div class="bg-white rounded-xl shadow-sm border border-gray-200">
		<form method="POST" action="{{ route('announcements.store') }}" class="p-6 sm:p-8">
			@csrf

			<!-- Title -->
			<div class="mb-6">
				<label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title <span class="text-red-500">*</span></label>
				<input type="text" id="title" name="title" value="{{ old('title') }}" required
					class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
					placeholder="e.g., Quiz tomorrow, Assignment deadline extended...">
				@error('title')
				<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Course Selection -->
			<div class="mb-6">
				<label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">Course <span class="text-red-500">*</span></label>
				<select id="course_id" name="course_id" required
					class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
					@if($courses->isEmpty()) disabled @endif>
					<option value="">Select a course...</option>
					@foreach($courses as $course)
					<option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
						{{ $course->title }}
					</option>
					@endforeach
				</select>
				@if($courses->isEmpty())
				<p class="mt-2 text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded p-2">
					You don’t have any courses yet. Create a course first.
				</p>
				@endif
				@error('course_id')
				<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Content -->
			<div class="mb-8">
				<label for="content" class="block text-sm font-medium text-gray-700 mb-2">Announcement Details <span class="text-red-500">*</span></label>
				<textarea id="content" name="content" rows="6" required
					class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
					placeholder="Enter the announcement details...">{{ old('content') }}</textarea>
				@error('content')
				<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<div class="flex items-center justify-end gap-3">
				<a href="{{ route('announcements.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
				<button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
					<i class="fas fa-bullhorn mr-2"></i>
					Create Announcement
				</button>
			</div>
		</form>
	</div>
</div>
@endsection

