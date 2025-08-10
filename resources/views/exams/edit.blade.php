@extends('layouts.dashboard')

@section('title', 'Edit Exam')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Exam</h1>
                <p class="text-gray-600">Update exam details</p>
            </div>
            <a href="{{ route('exams.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('exams.update', $exam) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Basic Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>Basic Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Exam Title *</label>
                    <input type="text" name="title" value="{{ old('title', $exam->title) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Course *</label>
                    <select name="course_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="">Select a course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $exam->course_id) == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                    <input type="number" name="duration" value="{{ old('duration', $exam->duration) }}" min="1" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">{{ old('description', $exam->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Grading -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-chart-bar text-green-600 mr-2"></i>Grading & Scoring
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Points *</label>
                    <input type="number" name="total_points" min="1" value="{{ old('total_points', $exam->total_points) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Passing Score (%) *</label>
                    <input type="number" name="passing_score" min="0" max="100" value="{{ old('passing_score', $exam->passing_score) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
            </div>
        </div>

        <!-- Schedule -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-calendar text-purple-600 mr-2"></i>Schedule
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $exam->start_datetime ? $exam->start_datetime->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                    <input type="time" name="start_time" value="{{ old('start_time', $exam->start_datetime ? $exam->start_datetime->format('H:i') : '') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $exam->end_datetime ? $exam->end_datetime->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                    <input type="time" name="end_time" value="{{ old('end_time', $exam->end_datetime ? $exam->end_datetime->format('H:i') : '') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
            </div>
        </div>

        <!-- Access Control -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-lock text-red-600 mr-2"></i>Access Control
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Access Control *</label>
                    <select name="access_control" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="all_students" {{ old('access_control', $exam->access_control) == 'all_students' ? 'selected' : '' }}>All Students</option>
                        <option value="selected_students" {{ old('access_control', $exam->access_control) == 'selected_students' ? 'selected' : '' }}>Selected Students</option>
                        <option value="password_required" {{ old('access_control', $exam->access_control) == 'password_required' ? 'selected' : '' }}>Password Required</option>
                        <option value="ip_restriction" {{ old('access_control', $exam->access_control) == 'ip_restriction' ? 'selected' : '' }}>IP Restriction</option>
                    </select>
                </div>
                <div id="passwordField" class="{{ old('access_control', $exam->access_control) == 'password_required' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Exam Password</label>
                    <input type="password" name="exam_password" value="{{ old('exam_password', $exam->exam_password) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" />
                </div>
            </div>
        </div>

        <!-- Advanced Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-cogs text-indigo-600 mr-2"></i>Advanced Settings
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="hidden" name="require_webcam" value="0" />
                        <input type="checkbox" name="require_webcam" value="1" {{ old('require_webcam', $exam->require_webcam) ? 'checked' : '' }} class="mr-2" />
                        <span class="text-sm text-gray-700">Require Webcam</span>
                    </label>
                    <label class="flex items-center">
                        <input type="hidden" name="screen_recording" value="0" />
                        <input type="checkbox" name="screen_recording" value="1" {{ old('screen_recording', $exam->screen_recording) ? 'checked' : '' }} class="mr-2" />
                        <span class="text-sm text-gray-700">Screen Recording</span>
                    </label>
                    <label class="flex items-center">
                        <input type="hidden" name="browser_lockdown" value="0" />
                        <input type="checkbox" name="browser_lockdown" value="1" {{ old('browser_lockdown', $exam->browser_lockdown) ? 'checked' : '' }} class="mr-2" />
                        <span class="text-sm text-gray-700">Browser Lockdown</span>
                    </label>
                    <label class="flex items-center">
                        <input type="hidden" name="disable_copy_paste" value="0" />
                        <input type="checkbox" name="disable_copy_paste" value="1" {{ old('disable_copy_paste', $exam->disable_copy_paste) ? 'checked' : '' }} class="mr-2" />
                        <span class="text-sm text-gray-700">Disable Copy/Paste</span>
                    </label>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Attempts *</label>
                        <select name="max_attempts" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                            <option value="1" {{ old('max_attempts', $exam->max_attempts) == 1 ? 'selected' : '' }}>1 Attempt</option>
                            <option value="2" {{ old('max_attempts', $exam->max_attempts) == 2 ? 'selected' : '' }}>2 Attempts</option>
                            <option value="3" {{ old('max_attempts', $exam->max_attempts) == 3 ? 'selected' : '' }}>3 Attempts</option>
                            <option value="5" {{ old('max_attempts', $exam->max_attempts) == 5 ? 'selected' : '' }}>5 Attempts</option>
                            <option value="-1" {{ old('max_attempts', $exam->max_attempts) == -1 ? 'selected' : '' }}>Unlimited</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Grade Calculation *</label>
                        <select name="grade_calculation" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                            <option value="highest" {{ old('grade_calculation', $exam->grade_calculation) == 'highest' ? 'selected' : '' }}>Highest Score</option>
                            <option value="latest" {{ old('grade_calculation', $exam->grade_calculation) == 'latest' ? 'selected' : '' }}>Latest Attempt</option>
                            <option value="average" {{ old('grade_calculation', $exam->grade_calculation) == 'average' ? 'selected' : '' }}>Average Score</option>
                            <option value="first" {{ old('grade_calculation', $exam->grade_calculation) == 'first' ? 'selected' : '' }}>First Attempt</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question Display *</label>
                        <select name="question_display" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                            <option value="all" {{ old('question_display', $exam->question_display) == 'all' ? 'selected' : '' }}>All Questions</option>
                            <option value="one" {{ old('question_display', $exam->question_display) == 'one' ? 'selected' : '' }}>One at a Time</option>
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="hidden" name="shuffle_questions" value="0" />
                            <input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions', $exam->shuffle_questions) ? 'checked' : '' }} class="mr-2" />
                            <span class="text-sm text-gray-700">Shuffle Questions</span>
                        </label>
                        <label class="flex items-center">
                            <input type="hidden" name="shuffle_answers" value="0" />
                            <input type="checkbox" name="shuffle_answers" value="1" {{ old('shuffle_answers', $exam->shuffle_answers) ? 'checked' : '' }} class="mr-2" />
                            <span class="text-sm text-gray-700">Shuffle Answer Options</span>
                        </label>
                        <label class="flex items-center">
                            <input type="hidden" name="auto_submit" value="0" />
                            <input type="checkbox" name="auto_submit" value="1" {{ old('auto_submit', $exam->auto_submit) ? 'checked' : '' }} class="mr-2" />
                            <span class="text-sm text-gray-700">Auto Submit when Time Expires</span>
                        </label>
                        <label class="flex items-center">
                            <input type="hidden" name="allow_late_submission" value="0" />
                            <input type="checkbox" name="allow_late_submission" value="1" {{ old('allow_late_submission', $exam->allow_late_submission) ? 'checked' : '' }} class="mr-2" />
                            <span class="text-sm text-gray-700">Allow Late Submission</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('exams.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" name="save_draft" class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Save as Draft</button>
            <button type="submit" name="publish" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update & Publish</button>
        </div>
    </form>
</div>

@section('scripts')
@vite('resources/js/pages/exams-edit.js')
@endsection
@endsection