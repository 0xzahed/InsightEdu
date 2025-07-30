<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Testing Panel - InsightEdu</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                <i class="fas fa-envelope-open-text mr-3"></i>
                Email Testing Panel
            </h1>
            <p class="text-gray-300">Test and send verification emails</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <span class="text-green-800">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                <span class="text-red-800">{{ session('error') }}</span>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Send Verification Email -->
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-2xl font-semibold text-white mb-6">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Verification Email
                </h2>

                <form method="POST" action="{{ route('email.send.verification') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-200 mb-2">
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', 'abu15-4716@diu.edu.bd') }}"
                            class="w-full px-3 py-2 bg-gray-100/20 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter email address"
                            required>
                        @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200">
                        <i class="fas fa-envelope mr-2"></i>
                        Send Verification Email
                    </button>
                </form>
            </div>

            <!-- Get Verification Link -->
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-2xl font-semibold text-white mb-6">
                    <i class="fas fa-link mr-2"></i>
                    Get Verification Link
                </h2>

                <form method="GET" action="{{ route('email.get.verification.link') }}" class="space-y-4">
                    <div>
                        <label for="link_email" class="block text-sm font-medium text-gray-200 mb-2">
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="link_email"
                            value="{{ old('email', 'abu15-4716@diu.edu.bd') }}"
                            class="w-full px-3 py-2 bg-gray-100/20 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter email address"
                            required>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        Generate Verification Link
                    </button>
                </form>
            </div>

            <!-- Test Email Configuration -->
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-2xl font-semibold text-white mb-6">
                    <i class="fas fa-cog mr-2"></i>
                    Test Email Config
                </h2>

                <form method="POST" action="{{ route('email.test') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="test_email" class="block text-sm font-medium text-gray-200 mb-2">
                            Test Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="test_email"
                            value="{{ old('email', 'zahed01x@gmail.com') }}"
                            class="w-full px-3 py-2 bg-gray-100/20 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter test email"
                            required>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200">
                        <i class="fas fa-vial mr-2"></i>
                        Send Test Email
                    </button>
                </form>
            </div>

            <!-- Manual Verification -->
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-2xl font-semibold text-white mb-6">
                    <i class="fas fa-check-double mr-2"></i>
                    Manual Verification
                </h2>

                <form method="GET" action="{{ route('email.manual.verify') }}" class="space-y-4">
                    <div>
                        <label for="manual_email" class="block text-sm font-medium text-gray-200 mb-2">
                            Email to Verify
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="manual_email"
                            value="{{ old('email', 'abu15-4716@diu.edu.bd') }}"
                            class="w-full px-3 py-2 bg-gray-100/20 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter email to verify"
                            required>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg font-medium transition duration-200">
                        <i class="fas fa-user-check mr-2"></i>
                        Manually Verify Email
                    </button>
                </form>
            </div>
        </div>

        <!-- Email Status Dashboard -->
        <div class="mt-8 glass-effect rounded-2xl p-6">
            <h2 class="text-2xl font-semibold text-white mb-6">
                <i class="fas fa-chart-bar mr-2"></i>
                Email Status Dashboard
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Unverified Users -->
                <div class="bg-red-500/20 rounded-lg p-4 border border-red-500/30">
                    <div class="text-center">
                        <i class="fas fa-user-times text-3xl text-red-400 mb-2"></i>
                        <h3 class="text-xl font-semibold text-white">
                            {{ \App\Models\User::where('email_verified_at', null)->count() }}
                        </h3>
                        <p class="text-red-300">Unverified Users</p>
                    </div>
                </div>

                <!-- Verified Users -->
                <div class="bg-green-500/20 rounded-lg p-4 border border-green-500/30">
                    <div class="text-center">
                        <i class="fas fa-user-check text-3xl text-green-400 mb-2"></i>
                        <h3 class="text-xl font-semibold text-white">
                            {{ \App\Models\User::whereNotNull('email_verified_at')->count() }}
                        </h3>
                        <p class="text-green-300">Verified Users</p>
                    </div>
                </div>

                <!-- Pending Verifications -->
                <div class="bg-yellow-500/20 rounded-lg p-4 border border-yellow-500/30">
                    <div class="text-center">
                        <i class="fas fa-hourglass-half text-3xl text-yellow-400 mb-2"></i>
                        <h3 class="text-xl font-semibold text-white">
                            {{ \App\Models\EmailVerification::where('is_used', false)->count() }}
                        </h3>
                        <p class="text-yellow-300">Pending Verifications</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 text-center space-x-4">
            <a
                href="{{ route('login') }}"
                class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition duration-200">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Go to Login
            </a>

            <a
                href="{{ route('register') }}"
                class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition duration-200">
                <i class="fas fa-user-plus mr-2"></i>
                Go to Register
            </a>

            <a
                href="{{ route('email.verify.form') }}"
                class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition duration-200">
                <i class="fas fa-envelope-open-text mr-2"></i>
                Email Verification
            </a>
        </div>
    </div>

    <script>
        // Auto-copy generated links to clipboard
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const verificationLink = urlParams.get('verification_link');

            if (verificationLink) {
                navigator.clipboard.writeText(verificationLink).then(function() {
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                    alert.innerHTML = '<i class="fas fa-check mr-2"></i>Verification link copied to clipboard!';
                    document.body.appendChild(alert);

                    setTimeout(() => {
                        alert.remove();
                    }, 3000);
                });
            }
        });
    </script>
</body>

</html>