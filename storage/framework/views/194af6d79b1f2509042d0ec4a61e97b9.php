<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InsightEdu - Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
        }

        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .role-card {
            transition: all 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-5px);
        }

        .role-card.selected {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
                <i class="fas fa-graduation-cap text-2xl text-indigo-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">InsightEdu</h1>
            <p class="text-indigo-100">Create your account to get started</p>
        </div>
        <!-- Registration Form -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl border border-white/20">

            <!-- Error Messages -->
            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
                    <div>
                        <h3 class="text-red-800 font-semibold">Registration Failed</h3>
                        <ul class="mt-2 text-red-700 text-sm list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Success Messages -->
            <?php if(session('success')): ?>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 mr-3 mt-0.5"></i>
                    <span class="text-green-800"><?php echo e(session('success')); ?></span>
                </div>
            </div>
            <?php endif; ?>

            <form id="registrationForm" class="space-y-6" method="POST" action="<?php echo e(route('register.submit')); ?>">
                <?php echo csrf_field(); ?>
                <!-- Role Selection -->
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-white mb-3">Select Your Role</label>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="role-card bg-white/10 p-4 rounded-xl cursor-pointer border border-white/20" data-role="student">
                            <div class="text-center">
                                <i class="fas fa-user-graduate text-2xl mb-2 text-white"></i>
                                <p class="text-sm font-medium text-white">Student</p>
                            </div>
                        </div>
                        <div class="role-card bg-white/10 p-4 rounded-xl cursor-pointer border border-white/20" data-role="instructor">
                            <div class="text-center">
                                <i class="fas fa-chalkboard-teacher text-2xl mb-2 text-white"></i>
                                <p class="text-sm font-medium text-white">Instructor</p>
                            </div>
                        </div>
                    </div>
                    <div id="roleError" class="text-red-300 text-sm hidden">Please select a role</div>
                </div>
                <!-- Personal Information -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">First Name</label>
                        <input type="text" id="firstName" name="first_name" required class="input-focus w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="Abu" value="<?php echo e(old('first_name')); ?>">
                        <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Last Name</label>
                        <input type="text" id="lastName" name="last_name" required class="input-focus w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="Zahed" value="<?php echo e(old('last_name')); ?>">
                        <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-white mb-2">University Email Address</label>
                    <input type="email" id="email" name="email" required class="input-focus w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="abu15-4716@diu.edu.bd" value="<?php echo e(old('email')); ?>">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <!-- Student ID (for students) / Employee ID (for instructors) -->
                <div id="idField" class="hidden">
                    <label id="idLabel" class="block text-sm font-medium text-white mb-2">Student ID</label>
                    <input type="text" id="userId" name="user_id" class="input-focus w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="221-15-4716" value="<?php echo e(old('user_id')); ?>">
                    <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-white mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="input-focus w-full px-4 py-3 pr-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="Create a strong password">
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white/60 hover:text-white">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-300 text-sm mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-white mb-2">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="password_confirmation" required class="input-focus w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300" placeholder="Confirm your password">
                </div>
                <!-- Terms and Conditions -->
                <div class="flex items-start space-x-3">
                    <input type="checkbox" id="terms" name="terms" required class="mt-1 w-4 h-4 text-indigo-600 bg-white/10 border-white/20 rounded focus:ring-indigo-500">
                    <label for="terms" class="text-sm text-white/90">
                        I agree to the <a href="#" class="text-indigo-200 hover:text-white underline">Terms of Service</a>
                        and <a href="#" class="text-indigo-200 hover:text-white underline">Privacy Policy</a>
                    </label>
                </div>
                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="w-full bg-white text-indigo-600 py-3 px-6 rounded-xl font-semibold hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300 transform hover:scale-105">
                    <span id="submitText">Create Account</span>
                    <i id="submitLoader" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                </button>
            </form>
            <!-- Login Link -->
            <div class="text-center mt-6">
                <p class="text-white/80">Already have an account?
                    <a href="<?php echo e(route('login')); ?>" class="text-indigo-200 hover:text-white font-medium underline">Sign In</a>
                </p>
            </div>
        </div>
        <!-- Success Message -->
        <div id="successMessage" class="hidden mt-6 bg-green-500/20 border border-green-400/30 rounded-xl p-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-400 mr-3"></i>
                <div>
                    <h3 class="text-green-400 font-medium">Registration Successful!</h3>
                    <p class="text-green-300 text-sm">Your account has been created. You can now sign in.</p>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo e(asset('js/registration.js')); ?>"></script>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/auth/registration.blade.php ENDPATH**/ ?>