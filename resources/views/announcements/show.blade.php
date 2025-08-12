@extends('layouts.dashboard')

@section('title', $announcement->title . ' - Announcement')

@section('content')
    <div class="max-w-4xl mx-auto py-6">
        <div class="mb-6">
            <a href="{{ route('announcements.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Announcements
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-6 border-b border-gray-200">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-book mr-2"></i>{{ $announcement->course->title ?? 'General' }}
                            </span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $announcement->title }}</h1>
                        <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500">
                            <span class="flex items-center"><i class="fas fa-user mr-2"></i>{{ $announcement->instructor->first_name ?? 'Unknown' }} {{ $announcement->instructor->last_name ?? '' }}</span>
                            <span class="flex items-center"><i class="fas fa-clock mr-2"></i>{{ $announcement->created_at->format('F j, Y \\a\\t g:i A') }}</span>
                            <span class="flex items-center"><i class="fas fa-calendar mr-2"></i>{{ $announcement->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-6">
                <div class="prose prose-lg max-w-none">
                    <div class="text-gray-700 leading-relaxed announcement-content">
                        {!! $announcement->content !!}
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button class="inline-flex items-center text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-bookmark mr-2"></i>Save for Later
                    </button>
                    <button class="inline-flex items-center text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-share mr-2"></i>Share
                    </button>
                </div>
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-list mr-2"></i>All Announcements
                </a>
            </div>
        </div>

        <!-- <div class="mt-10">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Related Announcements</h3>
            <div class="grid gap-4 md:grid-cols-2">
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-medium text-gray-900 mb-2">Assignment Deadline Extension</h4>
                    <p class="text-sm text-gray-600 mb-2">Deadline for Assignment 3 has been extended...</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Sample Course</span>
                        <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800">Read More</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow">
                    <h4 class="font-medium text-gray-900 mb-2">Lab Session Rescheduled</h4>
                    <p class="text-sm text-gray-600 mb-2">Lab session moved to next week...</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Sample Course</span>
                        <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800">Read More</a>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
@endsection

@section('scripts')
@vite('resources/js/pages/announcement-show.js')
@endsection