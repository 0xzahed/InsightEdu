<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="InsightEdu - Modern Course Management System">
    <meta name="keywords" content="education, course management, learning">
    <meta name="author" content="InsightEdu">

    <title>@yield('title', 'InsightEdu')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Prevent Back Button to Login Page -->
    @auth
    <script type="text/javascript">
        function preventBack() {
            window.history.forward();
        }
        setTimeout("preventBack()", 0);
        window.onunload = function() {
            null
        };
    </script>
    @endauth

    <!-- Tailwind CSS with Enhanced Configuration -->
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
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-up': 'slideUp 0.4s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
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

    @yield('head')

    <style>
        /* Enhanced CSS for better responsive design */
        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Enhanced animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes bounceSubtle {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        /* Better form styling */
        .form-container {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .form-input {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.15);
        }

        /* Enhanced responsive navigation */
        .nav-blur {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.95);
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            .mobile-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .mobile-text {
                font-size: 0.875rem;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    <!-- Enhanced Navigation -->
    <nav class="nav-blur shadow-lg border-b border-gray-200 mb-6 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-gray-800 tracking-wide hover:text-indigo-600 transition-colors">
                        <i class="fas fa-graduation-cap text-indigo-600 mr-2"></i>
                        InsightEdu
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6">
                    @auth
                    <a href="/logout" class="text-gray-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-sign-out-alt mr-1"></i>
                        Logout
                    </a>
                    @else
                    <a href="/login" class="text-gray-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-sign-in-alt mr-1"></i>
                        Login
                    </a>
                    <a href="/register" class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-user-plus mr-1"></i>
                        Register
                    </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-indigo-600 p-2 rounded-md">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    @auth
                    <a href="/logout" class="text-gray-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i>
                        Logout
                    </a>
                    @else
                    <a href="/login" class="text-gray-600 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-sign-in-alt mr-1"></i>
                        Login
                    </a>
                    <a href="/register" class="bg-indigo-600 text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-user-plus mr-1"></i>
                        Register
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        @yield('content')
    </main>

    <!-- Mobile menu toggle script -->
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    @auth
    <script>
        // Back Button Prevention for Logged in Users - ব্যাক বাটন disable করার জন্য
        (function() {
            const currentUserRole = '{{ Auth::user()->role }}';
            const studentDashboardUrl = '{{ route("student.dashboard") }}';
            const instructorDashboardUrl = '{{ route("instructor.dashboard") }}';

            // Dashboard এ redirect করার function
            function redirectToUserDashboard() {
                if (currentUserRole === 'student') {
                    window.location.href = studentDashboardUrl;
                } else if (currentUserRole === 'instructor') {
                    window.location.href = instructorDashboardUrl;
                }
            }

            // Dashboard এ force redirect করার function (history replace)
            function forceRedirectToDashboard() {
                if (currentUserRole === 'student') {
                    window.location.replace(studentDashboardUrl);
                } else if (currentUserRole === 'instructor') {
                    window.location.replace(instructorDashboardUrl);
                }
            }

            // Browser history manipulation করে back button prevent করা
            if (window.history && window.history.pushState) {
                // একটা fake history entry add করি
                window.history.pushState('backButtonBlocked', null, '');

                // যখন user back button press করবে এই event fire হবে
                window.addEventListener('popstate', function(event) {
                    if (event.state === 'backButtonBlocked') {
                        // User back যেতে চেষ্টা করেছে, আবার forward push করি
                        window.history.pushState('backButtonBlocked', null, '');
                        redirectToUserDashboard();
                    }
                });
            }

            // Additional security - page unload এর সময় back prevent করা
            window.addEventListener('beforeunload', function(e) {
                // এটা কিছু back navigation attempt prevent করবে
                return;
            });

            // Page load হওয়ার সময় back button functionality disable করা
            window.onload = function() {
                if (typeof history.pushState === "function") {
                    // একটা dummy history entry create করি
                    history.pushState("sessionProtected", null, null);

                    // Back button press detection এবং prevention
                    window.onpopstate = function() {
                        // আবার একটা dummy entry push করি
                        history.pushState('sessionSecured', null, null);
                        // Force redirect to appropriate dashboard
                        forceRedirectToDashboard();
                    };
                }
            };
        })();
    </script>
    @endauth

    @yield('scripts')
</body>

</html>