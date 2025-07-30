<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verified Successfully - InsightEdu</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .success-animation {
            animation: successPulse 2s infinite;
        }

        @keyframes successPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f39c12;
            animation: confetti-fall 3s linear infinite;
        }

        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-green-400 via-blue-500 to-purple-600 min-h-screen">
    <!-- Confetti Animation -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="confetti" style="left: 10%; animation-delay: 0s; background: #e74c3c;"></div>
        <div class="confetti" style="left: 20%; animation-delay: 0.5s; background: #f39c12;"></div>
        <div class="confetti" style="left: 30%; animation-delay: 1s; background: #2ecc71;"></div>
        <div class="confetti" style="left: 40%; animation-delay: 1.5s; background: #3498db;"></div>
        <div class="confetti" style="left: 50%; animation-delay: 2s; background: #9b59b6;"></div>
        <div class="confetti" style="left: 60%; animation-delay: 2.5s; background: #e67e22;"></div>
        <div class="confetti" style="left: 70%; animation-delay: 3s; background: #1abc9c;"></div>
        <div class="confetti" style="left: 80%; animation-delay: 3.5s; background: #e91e63;"></div>
        <div class="confetti" style="left: 90%; animation-delay: 4s; background: #ff9800;"></div>
    </div>

    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full text-center">
            <!-- Success Icon -->
            <div class="success-animation mb-8">
                <div class="mx-auto w-32 h-32 bg-white rounded-full flex items-center justify-center shadow-2xl">
                    <i class="fas fa-check-circle text-6xl text-green-500"></i>
                </div>
            </div>

            <!-- Success Message -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white/20">
                <h1 class="text-4xl font-bold text-white mb-4">
                    🎉 Email Verified!
                </h1>

                <p class="text-xl text-green-100 mb-6">
                    Your email has been successfully verified
                </p>

                <!-- User Info -->
                @if(isset($user))
                <div class="bg-white/20 rounded-lg p-4 mb-6">
                    <div class="text-white">
                        <p class="font-semibold">Welcome, {{ $user->name }}!</p>
                        <p class="text-sm text-green-100">{{ $user->email }}</p>
                        <p class="text-xs text-gray-200 mt-2">
                            Verified at: {{ now()->format('M d, Y h:i A') }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- Next Steps -->
                <div class="text-left mb-6">
                    <h3 class="text-lg font-semibold text-white mb-3">Next Steps:</h3>
                    <ul class="space-y-2 text-green-100">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-400 mr-3"></i>
                            Complete your profile setup
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-400 mr-3"></i>
                            Explore available courses
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-400 mr-3"></i>
                            Join your first class
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a
                        href="{{ route('dashboard') }}"
                        class="block w-full bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-semibold transition duration-200 shadow-lg">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Go to Dashboard
                    </a>

                    <a
                        href="{{ route('login') }}"
                        class="block w-full bg-white/20 hover:bg-white/30 text-white py-3 px-6 rounded-lg font-semibold transition duration-200 border border-white/30">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login to Continue
                    </a>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 pt-6 border-t border-white/20">
                    <p class="text-sm text-green-100">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Your account is now secure and ready to use
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-white/80 text-sm">
                    Need help? Contact us at
                    <a href="mailto:support@insightedu.com" class="text-yellow-300 hover:text-yellow-200">
                        support@insightedu.com
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Auto-redirect to dashboard after 10 seconds
        setTimeout(function() {
            window.location.href = '{{ route("login") }}';
        }, 10000);

        // Countdown timer
        let countdown = 10;
        const timer = setInterval(function() {
            countdown--;
            if (countdown <= 0) {
                clearInterval(timer);
            }
        }, 1000);

        // Welcome sound effect (optional)
        document.addEventListener('DOMContentLoaded', function() {
            // You can add a success sound here
            console.log('🎉 Email verification successful!');
        });
    </script>
</body>

</html>