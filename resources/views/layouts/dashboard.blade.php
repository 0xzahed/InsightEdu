<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="InsightEdu - Modern Course Management System">
    <meta name="keywords" content="education, course management, learning, students, instructors">
    <meta name="author" content="InsightEdu">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'InsightEdu')">
    <meta property="og:description" content="Modern Course Management System">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="@yield('title', 'InsightEdu')">

    <title>@yield('title', 'InsightEdu')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Tailwind CSS with Custom Configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    screens: {
                        'xs': '475px',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'pulse-slow': 'pulse 3s infinite',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Enhanced CSS with better responsive design */
        * {
            box-sizing: border-box;
        }
        
        /* Rich Text Content Styles for Announcements */
        .announcement-content h1, .announcement-content h2, .announcement-content h3, .announcement-content h4, .announcement-content h5, .announcement-content h6 {
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
            line-height: 1.25;
        }
        .announcement-content h1 { font-size: 2rem; color: #1f2937; }
        .announcement-content h2 { font-size: 1.75rem; color: #1f2937; }
        .announcement-content h3 { font-size: 1.5rem; color: #374151; }
        .announcement-content h4 { font-size: 1.25rem; color: #374151; }
        .announcement-content h5 { font-size: 1.125rem; color: #4b5563; }
        .announcement-content h6 { font-size: 1rem; color: #4b5563; }
        
        .announcement-content p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .announcement-content ul, .announcement-content ol {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }
        
        .announcement-content ul li {
            list-style-type: disc;
            margin-bottom: 0.25rem;
        }
        
        .announcement-content ol li {
            list-style-type: decimal;
            margin-bottom: 0.25rem;
        }
        
        .announcement-content blockquote {
            border-left: 4px solid #3b82f6;
            padding-left: 1rem;
            margin: 1rem 0;
            font-style: italic;
            color: #6b7280;
            background-color: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
        }
        
        .announcement-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .announcement-content table th,
        .announcement-content table td {
            border: 1px solid #d1d5db;
            padding: 0.75rem;
            text-align: left;
        }
        
        .announcement-content table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
        }
        
        .announcement-content a {
            color: #3b82f6;
            text-decoration: underline;
        }
        
        .announcement-content a:hover {
            color: #1d4ed8;
        }
        
        .announcement-content strong, .announcement-content b {
            font-weight: 600;
        }
        
        .announcement-content em, .announcement-content i {
            font-style: italic;
        }
        
        .announcement-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 1rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .announcement-content pre {
            background-color: #f3f4f6;
            border-radius: 0.5rem;
            padding: 1rem;
            overflow-x: auto;
            margin: 1rem 0;
            border: 1px solid #e5e7eb;
        }
        
        .announcement-content code {
            background-color: #f3f4f6;
            padding: 0.125rem 0.25rem;
            border-radius: 0.25rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.875em;
            color: #e11d48;
        }
        
        .announcement-content hr {
            border: none;
            border-top: 2px solid #e5e7eb;
            margin: 2rem 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Reduced Card Hover Effects */
        .card-hover {
            transition: all 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.08);
        }

        /* Better Progress Bar */
        .progress-bar {
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Enhanced Notification Animation */
        .notification-dot {
            animation: pulse-glow 2s infinite;
        }

        @keyframes pulse-glow {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.1);
            }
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

        @keyframes slideUp {
            from {
                transform: translateY(10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Responsive Design Enhancements */
        @media (max-width: 768px) {
            .card-hover:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Enhanced Form Styling */
        .form-input {
            transition: all 0.3s ease;
        }

        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
        }

        /* Mobile Navigation Enhancement */
        @media (max-width: 1024px) {
            .mobile-menu {
                backdrop-filter: blur(10px);
                background: rgba(255, 255, 255, 0.95);
            }
        }

    /* Removed stray malformed keyframe fragment */

        /* Adjust layout for sidebar and main content */
        .main-content {
            margin-left: 16rem;
            padding: 2rem 1.5rem;
            padding-top: 1.5rem;
            background-color: #f9fafb;
            min-height: calc(100vh - 4rem);
            overflow-y: auto;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
                padding-top: 1rem;
            }
        }

        /* Additional responsive spacing */
        @media (max-width: 640px) {
            .main-content {
                padding: 0.75rem;
                padding-top: 0.75rem;
            }
        }

        .sidebar {
            position: fixed;
            top: 4rem;
            left: 0;
            width: 16rem;
            height: calc(100vh - 4rem);
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            overflow-x: hidden;
            /* Enhanced scrolling for mobile */
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #d1d5db #f9fafb;
        }

        /* Custom scrollbar for webkit browsers */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f9fafb;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                transition: transform 0.3s ease-in-out;
                z-index: 40;
                /* Improved mobile scrolling */
                touch-action: pan-y;
            }

            .sidebar.-translate-x-full {
                transform: translateX(-100%);
            }

            .sidebar:not(.-translate-x-full) {
                transform: translateX(0);
            }
        }

        /* Mobile overlay */
        @media (max-width: 1024px) {
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 30;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }

            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }

        /* Notification Popup Styles */
        .notification-popup {
            position: fixed;
            top: 4.5rem;
            right: 1rem;
            width: 320px;
            max-height: 400px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            z-index: 9999;
            transform: translateY(-10px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .notification-popup.show {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .notification-item {
            transition: background-color 0.2s ease;
        }

        .notification-item:hover {
            background-color: #f9fafb;
        }

        .notification-badge {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-3px);
            }

            60% {
                transform: translateY(-1px);
            }
        }

    </style>
    @yield('additional-styles')
</head>

<body class="bg-gray-50 min-h-screen"
    data-user-role="{{ Auth::user()->role }}"
    data-user-name="{{ Auth::user()->first_name }}">
    <!-- Navigation Header -->
    @include('components.navigation')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content lg:ml-64 pt-20">
        <div class="container mx-auto max-w-7xl">
            @yield('content')
        </div>
    </div>

    <!-- Notification Popup -->
    @include('components.notification-popup')

    <!-- Common Scripts -->
        @vite(['resources/js/layouts/app-layout.js','resources/js/layouts/sidebar-layout.js'])

    <!-- Page Specific Scripts -->
    @yield('scripts')
</body>

</html>