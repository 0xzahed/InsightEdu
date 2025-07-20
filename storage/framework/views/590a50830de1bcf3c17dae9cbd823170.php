<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - InsightEdu</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl floating-animation"></div>
        <div class="absolute bottom-1/4 right-1/4 w-48 h-48 bg-white/10 rounded-full blur-3xl floating-animation" style="animation-delay: 2s;"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                <i class="fas fa-graduation-cap text-2xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">InsightEdu</h1>
            <p class="text-white/80">Forgot Your Password?</p>
        </div>

        <!-- Forgot Password Form -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <div class="text-center mb-6">
                <i class="fas fa-lock text-4xl text-white/80 mb-4"></i>
                <h2 class="text-2xl font-bold text-white mb-2">Reset Password</h2>
                <p class="text-white/70 text-sm">Enter your email address and we'll send you a link to reset your password.</p>
            </div>

            <?php if(session('success')): ?>
            <div class="bg-green-500/20 border border-green-400/30 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-400 mr-3"></i>
                    <div>
                        <p class="text-green-300 text-sm"><?php echo e(session('success')); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="bg-red-500/20 border border-red-400/30 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                    <div>
                        <p class="text-red-300 text-sm"><?php echo e(session('error')); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email')); ?>" id="forgotPasswordForm">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-white mb-2">University Email Address</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" required
                            class="input-focus w-full px-4 py-3 pl-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300"
                            placeholder="abu15-4716@diu.edu.bd" value="<?php echo e(old('email')); ?>">
                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-white/60"></i>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="w-full bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50 backdrop-blur-sm border border-white/20">
                    <span id="submitText">Send Reset Link</span>
                    <div id="submitLoader" class="hidden">
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        Sending...
                    </div>
                </button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center mt-6">
                <p class="text-white/80">Remember your password?
                    <a href="<?php echo e(route('login')); ?>" class="text-indigo-200 hover:text-white font-medium underline">Sign In</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('forgotPasswordForm').addEventListener('submit', function() {
            document.getElementById('submitText').classList.add('hidden');
            document.getElementById('submitLoader').classList.remove('hidden');
            document.getElementById('submitBtn').disabled = true;
        });
    </script>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>