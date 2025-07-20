<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\EmailVerification;
use App\Mail\OTPVerification;
use App\Mail\PasswordResetMail;

class AuthController extends Controller
{
    /**
     * Login form show করার method
     * Route middleware এর মাধ্যমে logged in user রা এখানে আসতে পারবে না
     */
    public function showLoginForm()
    {
        // যদি user already logged in থাকে, তাহলে appropriate dashboard এ redirect করি
        if (Auth::check()) {
            $authenticatedUser = Auth::user();
            if ($authenticatedUser->role === 'student') {
                return redirect()->route('student.dashboard');
            } elseif ($authenticatedUser->role === 'instructor') {
                return redirect()->route('instructor.dashboard');
            }
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:student,instructor,admin',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['role'] = $request->role;

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if email is verified
            if (!$user->email_verified) {
                Auth::logout();
                session(['verification_email' => $request->email]);
                return redirect()->route('email.verify.form')
                    ->with('error', 'Please verify your email before logging in.');
            }

            $request->session()->regenerate();

            // Redirect based on user role
            if ($user->role === 'student') {
                return redirect()->route('student.dashboard');
            } elseif ($user->role === 'instructor') {
                return redirect()->route('instructor.dashboard');
            }
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials for the selected role.',
        ]);
    }

    /**
     * Registration form show করার method
     * Route middleware (guest) এর কারণে logged in user রা এখানে access করতে পারবে না
     * তবুও additional check রাখা হয়েছে security এর জন্য
     */
    public function showRegistrationForm()
    {
        // যদি user already logged in থাকে, তাহলে appropriate dashboard এ redirect করি
        if (Auth::check()) {
            $authenticatedUser = Auth::user();
            if ($authenticatedUser->role === 'student') {
                return redirect()->route('student.dashboard');
            } elseif ($authenticatedUser->role === 'instructor') {
                return redirect()->route('instructor.dashboard');
            }
        }

        return view('auth.registration');
    }

    public function register(Request $request)
    {
        // Debug log
        Log::info('Registration attempt started', [
            'email' => $request->email,
            'role' => $request->role,
            'request_data' => $request->except(['password', 'password_confirmation'])
        ]);

        // Base validation rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|regex:/@diu\.edu\.bd$/|unique:users,email',
            'password' => 'required|confirmed|min:6|max:32',
            'role' => 'required|in:student,instructor',
        ];

        // Custom validation messages
        $messages = [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.regex' => 'Email must be a valid @diu.edu.bd address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters long.',
            'password.max' => 'Password must not exceed 32 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'role.required' => 'Please select a role.',
            'role.in' => 'Please select a valid role (Student or Instructor).',
        ];

        // Role-specific validation
        if ($request->role === 'student') {
            $rules['student_id'] = 'required|string|max:50|unique:users,user_id';
            $messages['student_id.required'] = 'Student ID is required.';
            $messages['student_id.unique'] = 'This Student ID is already registered.';
            $messages['student_id.max'] = 'Student ID must not exceed 50 characters.';
        } elseif ($request->role === 'instructor') {
            $rules['employee_id'] = 'required|string|max:50|unique:users,user_id';
            $messages['employee_id.required'] = 'Employee ID is required.';
            $messages['employee_id.unique'] = 'This Employee ID is already registered.';
            $messages['employee_id.max'] = 'Employee ID must not exceed 50 characters.';
        }

        // Validate the request
        $validated = $request->validate($rules, $messages);

        // Determine the user ID based on role
        $userId = $request->role === 'student' ? $request->student_id : $request->employee_id;

        try {
            // Store registration data in session (don't create user yet)
            session([
                'registration_data' => [
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => $validated['role'],
                    'user_id' => $userId,
                    'student_id' => $request->role === 'student' ? $request->student_id : null,
                    'employee_id' => $request->role === 'instructor' ? $request->employee_id : null,
                ]
            ]);

            // Generate and send OTP
            $verification = EmailVerification::generateOTP($validated['email']);

            // Send OTP email
            $this->sendOTPEmail($validated['email'], $verification->otp);

            // Store email in session for verification page
            session(['verification_email' => $validated['email']]);

            // Redirect to verification page
            return redirect()->route('email.verify.form')->with('success', 'Please check your email for verification code to complete registration.');
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Registration failed: ' . $e->getMessage());

            // Return with error message
            return back()->withInput()->withErrors(['general' => 'Registration failed. Please try again.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // Email verification methods
    public function showVerificationForm()
    {
        $email = session('verification_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'No email found for verification.');
        }
        return view('auth.verify-email', compact('email'));
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('verification_email');
        $registrationData = session('registration_data');

        if (!$email || !$registrationData) {
            return redirect()->route('register')->with('error', 'Session expired. Please register again.');
        }

        // Find and validate OTP
        $verification = EmailVerification::where('email', $email)
            ->where('otp', $request->otp)
            ->where('is_verified', false)
            ->first();

        if (!$verification || !$verification->isValid()) {
            return back()->withErrors(['otp' => 'Invalid or expired verification code.']);
        }

        try {
            // Now create the user after successful OTP verification
            $user = User::create([
                'first_name' => $registrationData['first_name'],
                'last_name' => $registrationData['last_name'],
                'email' => $registrationData['email'],
                'password' => $registrationData['password'],
                'role' => $registrationData['role'],
                'user_id' => $registrationData['user_id'],
                'student_id' => $registrationData['student_id'],
                'employee_id' => $registrationData['employee_id'],
                'email_verified' => true, // Mark as verified
            ]);

            // Mark verification as used
            $verification->update(['is_verified' => true]);

            // Clear sessions
            session()->forget(['verification_email', 'registration_data']);

            return redirect()->route('login')->with('success', 'Registration completed successfully! You can now login.');
        } catch (\Exception $e) {
            Log::error('User creation failed after OTP verification: ' . $e->getMessage());
            return back()->withErrors(['otp' => 'Registration failed. Please try again.']);
        }
    }

    public function resendOTP(Request $request)
    {
        $email = session('verification_email');
        if (!$email) {
            return redirect()->route('register')->with('error', 'No email found for verification.');
        }

        try {
            $verification = EmailVerification::generateOTP($email);
            $this->sendOTPEmail($email, $verification->otp);

            return back()->with('success', 'Verification code sent successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to resend OTP: ' . $e->getMessage());
            return back()->with('error', 'Failed to send verification code. Please try again.');
        }
    }

    private function sendOTPEmail($email, $otp)
    {
        try {
            // Log the OTP for debugging
            Log::info("Sending OTP to {$email}: {$otp}");

            // Send the actual email
            Mail::to($email)->send(new OTPVerification($otp));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Show Forgot Password Form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send Password Reset Link
     */
    public function sendPasswordResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Generate a new token
        $token = Str::random(64);

        // Store the token in database
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        // Send email with reset link
        try {
            Mail::to($request->email)->send(new PasswordResetMail($token, $request->email));

            return back()->with('success', 'Password reset link has been sent to your email address.');
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage());
            return back()->with('error', 'Failed to send password reset email. Please try again.');
        }
    }

    /**
     * Show Reset Password Form
     */
    public function showResetPasswordForm($token, Request $request)
    {
        $email = $request->email;

        // Verify token exists and is not expired (60 minutes)
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $token)
            ->where('created_at', '>', Carbon::now()->subHours(1))
            ->first();

        if (!$passwordReset) {
            return redirect()->route('login')->with('error', 'Invalid or expired password reset token.');
        }

        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    }

    /**
     * Reset Password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        // Verify token exists and is not expired
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->where('created_at', '>', Carbon::now()->subHours(1))
            ->first();

        if (!$passwordReset) {
            return back()->with('error', 'Invalid or expired password reset token.');
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password has been reset successfully. You can now login with your new password.');
    }
}
