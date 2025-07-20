<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-20 w-20 bg-white rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-envelope-open-text text-purple-600 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">Verify Your Email</h2>
                <p class="text-white/80 mb-4">We've sent a 6-digit verification code to:</p>
                <p class="text-indigo-200 font-semibold">{{ $email }}</p>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <span class="text-green-800">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <span class="text-red-800">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Verification Form -->
            <div class="glass-effect rounded-2xl p-8 shadow-2xl border border-white/20">
                <form method="POST" action="{{ route('email.verify.submit') }}" class="space-y-6">
                    @csrf
                    
                    <!-- OTP Input -->
                    <div>
                        <label for="otp" class="block text-white font-medium mb-2">
                            <i class="fas fa-key mr-2"></i>
                            Verification Code
                        </label>
                        <input 
                            type="text" 
                            id="otp" 
                            name="otp" 
                            maxlength="6"
                            placeholder="Enter 6-digit code"
                            class="w-full px-4 py-3 border border-white/20 rounded-lg bg-white/10 text-white placeholder-white/60 text-center text-2xl tracking-widest font-mono focus:outline-none focus:ring-2 focus:ring-white/30 @error('otp') border-red-500 @enderror"
                            required
                            autocomplete="off"
                        >
                        @error('otp')
                            <p class="mt-2 text-red-300 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full bg-white text-indigo-600 py-3 px-4 rounded-lg font-semibold hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-200"
                    >
                        <i class="fas fa-check mr-2"></i>
                        Verify Email
                    </button>
                </form>

                <!-- Resend Section -->
                <div class="mt-6 pt-6 border-t border-white/20 text-center">
                    <p class="text-white/80 mb-3">Didn't receive the code?</p>
                    <form method="POST" action="{{ route('email.verify.resend') }}" class="inline">
                        @csrf
                        <button 
                            type="submit" 
                            class="text-indigo-200 hover:text-white font-semibold underline"
                        >
                            <i class="fas fa-redo mr-1"></i>
                            Resend Code
                        </button>
                    </form>
                </div>

                <!-- Back to Registration -->
                <div class="mt-4 text-center">
                    <a href="{{ route('register') }}" class="text-white/60 hover:text-white text-sm">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Registration
                    </a>
                </div>
            </div>

            <!-- Info -->
            <div class="glass-effect rounded-lg p-4 border border-white/20">
                <div class="text-white/80 text-sm">
                    <p class="font-semibold mb-2">📧 Check your email for the verification code</p>
                    <p>• Code expires in 10 minutes</p>
                    <p>• Only @diu.edu.bd emails accepted</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-format OTP input
        document.getElementById('otp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.length > 6) {
                value = value.substring(0, 6);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>
