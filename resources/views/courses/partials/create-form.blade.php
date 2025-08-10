{{-- Reusable Course Create Form Card (no full-page wrapper) --}}
<div id="createCourseCard" class="w-full max-w-4xl bg-white rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto border border-gray-200 animate-fade-in">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 flex items-center justify-between rounded-t-2xl">
        <h3 class="text-xl font-semibold text-white flex items-center"><i class="fas fa-plus-circle mr-2"></i>Create New Course</h3>
        <button type="button" class="text-white/80 hover:text-white transition" data-close-create aria-label="Close">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
    <form action="{{ route('courses.store') }}" method="POST" class="p-6 space-y-8">
        @csrf
        @if ($errors->any())
            <div class="rounded-md bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Please fix the following:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Name <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Data Structures & Algorithms" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g., CSE 201" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisite Courses</label>
                <input type="text" name="prerequisites" value="{{ old('prerequisites') }}" placeholder="e.g., CSE 101, MATH 205" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50">
                <p class="text-xs text-gray-500 mt-1">Comma separated codes</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Student Capacity <span class="text-red-500">*</span></label>
                <input type="number" name="capacity" value="{{ old('capacity') }}" placeholder="50" min="1" max="200" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Course Password <span class="text-red-500">*</span></label>
            <input type="text" name="password" value="{{ old('password') }}" placeholder="Enrollment password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
            <p class="text-xs text-gray-500 mt-1">Required for students to enroll</p>
        </div>
        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
            <button type="button" data-close-create class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium flex items-center"><i class="fas fa-times mr-2"></i>Cancel</button>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium shadow-sm flex items-center"><i class="fas fa-save mr-2"></i>Create Course</button>
        </div>
    </form>
</div><div id="createCourseModal" class="w-full max-w-4xl bg-white rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto border border-gray-200">
	<div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 flex items-center justify-between">
		<h3 class="text-xl font-semibold text-white flex items-center"><i class="fas fa-plus-circle mr-2"></i>Create New Course</h3>
		<button type="button" class="text-white/80 hover:text-white transition" data-close-create aria-label="Close">
			<i class="fas fa-times text-xl"></i>
		</button>
	</div>
	<form action="{{ route('courses.store') }}" method="POST" class="p-6 space-y-8">
		@csrf
		@if ($errors->any())
			<div class="rounded-md bg-red-50 p-4">
				<div class="flex">
					<div class="flex-shrink-0">
						<i class="fas fa-exclamation-triangle text-red-400"></i>
					</div>
					<div class="ml-3">
						<h3 class="text-sm font-medium text-red-800">Please fix the following:</h3>
						<ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				</div>
			</div>
		@endif
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-2">Course Name <span class="text-red-500">*</span></label>
				<input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Data Structures & Algorithms" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-2">Course Code <span class="text-red-500">*</span></label>
				<input type="text" name="code" value="{{ old('code') }}" placeholder="e.g., CSE 201" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
			</div>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-2">Prerequisite Courses</label>
				<input type="text" name="prerequisites" value="{{ old('prerequisites') }}" placeholder="e.g., CSE 101, MATH 205" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50">
				<p class="text-xs text-gray-500 mt-1">Comma separated codes</p>
			</div>
			<div>
				<label class="block text-sm font-medium text-gray-700 mb-2">Student Capacity <span class="text-red-500">*</span></label>
				<input type="number" name="capacity" value="{{ old('capacity') }}" placeholder="50" min="1" max="200" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
			</div>
		</div>
		<div>
			<label class="block text-sm font-medium text-gray-700 mb-2">Course Password <span class="text-red-500">*</span></label>
			<input type="text" name="password" value="{{ old('password') }}" placeholder="Enrollment password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" required>
			<p class="text-xs text-gray-500 mt-1">Required for students to enroll</p>
		</div>
		<div class="flex justify-end space-x-3 pt-6 border-t border-gray-100">
			<button type="button" data-close-create class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium flex items-center"><i class="fas fa-times mr-2"></i>Cancel</button>
			<button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium shadow-sm flex items-center"><i class="fas fa-save mr-2"></i>Create Course</button>
		</div>
	</form>
</div>
