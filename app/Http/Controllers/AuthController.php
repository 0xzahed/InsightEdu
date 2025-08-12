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
use Laravel\Socialite\Facades\Socialite;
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

        // Set cache control headers to prevent back button access after login
        $response = response()->view('auth.login');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, post-check=0, pre-check=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        
        return $response;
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

        // Set cache control headers to prevent back button access after login
        $response = response()->view('auth.registration');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, post-check=0, pre-check=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        
        return $response;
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

            // Generate and send verification token/link
            $verification = EmailVerification::generateToken($validated['email']);

            // Send verification link email
            $this->sendVerificationLinkEmail($validated['email'], $verification->token);

            // Store email in session for verification page
            session(['verification_email' => $validated['email']]);

            // Redirect with success message
            return redirect()->route('email.verify.form')->with('success', 'Please check your email and click the verification link to complete registration.');
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Registration failed: ' . $e->getMessage());

            // Return with error message
            return back()->withInput()->withErrors(['general' => 'Registration failed. Please try again.']);
        }
    }

    public function logout(Request $request)
    {
        // Clear session data completely
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Clear all cookies related to authentication
        $response = redirect('/login')->with('success', 'Successfully logged out');
        
        // Set cache control headers to prevent back button access to protected pages
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, post-check=0, pre-check=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        
        // Clear any remember me cookies
        $response->cookie('remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d', '', -1);
        $response->cookie('laravel_session', '', -1);
        
        return $response;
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
     * Send verification link email
     */
    private function sendVerificationLinkEmail($email, $token)
    {
        try {
            // Log the verification link for debugging
            $verificationUrl = route('email.verify.link', ['token' => $token]);
            Log::info("Sending verification link to {$email}: {$verificationUrl}");

            // Log mail configuration for debugging
            Log::info('Mail Configuration:', [
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'username' => config('mail.mailers.smtp.username'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]);

            // Send the verification link email
            Mail::to($email)->send(new \App\Mail\EmailVerificationLink($email, $verificationUrl));

            Log::info('Verification link email sent successfully to: ' . $email);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send verification link email to ' . $email . ': ' . $e->getMessage());
            Log::error('Mail error details: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Mail error trace: ' . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Verify email using verification link
     */
    public function verifyEmailLink($token)
    {
        try {
            // Verify the token
            $email = EmailVerification::verifyToken($token);

            if (!$email) {
                return redirect()->route('login')
                    ->with('error', 'Invalid or expired verification link. Please try registering again.');
            }

            // Find and activate the user
            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->route('register')
                    ->with('error', 'User account not found. Please register again.');
            }

            // Activate the user account
            $user->update([
                'email_verified' => true,
                'email_verified_at' => now(),
            ]);

            Log::info('User email verified via link: ' . $email);

            // Show success page with user info
            return view('email.verification-success', compact('user'))
                ->with('success', 'Email verified successfully! You can now login to your account.');
        } catch (\Exception $e) {
            Log::error('Email verification link error: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Verification failed. Please try again or contact support.');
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

    /**
     * Redirect to Google OAuth for Registration
     */
    public function redirectToGoogleForRegistration()
    {
        try {
            // Clear any existing session data
            session()->forget(['google_oauth_type', 'state']);
            
            // Store that this is a registration request
            session(['google_oauth_type' => 'registration']);
            
            // Get the redirect URL and add account selection
            $redirectResponse = Socialite::driver('google')->redirect();
            $redirectUrl = $redirectResponse->getTargetUrl();
            
            // Add prompt=select_account to force account selection
            if (strpos($redirectUrl, '?') !== false) {
                $redirectUrl .= '&prompt=select_account';
            } else {
                $redirectUrl .= '?prompt=select_account';
            }
            
            return redirect($redirectUrl);
        } catch (\Exception $e) {
            Log::error('Google OAuth Registration Redirect Error: ' . $e->getMessage());
            return redirect()->route('register')->with('error', 'Google registration is currently unavailable. Please try again later.');
        }
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        try {
            // Clear any existing session data
            session()->forget(['google_oauth_type', 'state']);
            
            // Get the redirect URL and add account selection
            $redirectResponse = Socialite::driver('google')->redirect();
            $redirectUrl = $redirectResponse->getTargetUrl();
            
            // Add prompt=select_account to force account selection
            if (strpos($redirectUrl, '?') !== false) {
                $redirectUrl .= '&prompt=select_account';
            } else {
                $redirectUrl .= '?prompt=select_account';
            }
            
            return redirect($redirectUrl);
        } catch (\Exception $e) {
            Log::error('Google OAuth Redirect Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Google authentication is currently unavailable. Please try again later.');
        }
    }

    /**
     * Handle Google OAuth Callback
     */
    public function handleGoogleCallback()
    {
        try {
            // Check for error in callback
            if (request()->has('error')) {
                $error = request()->get('error');
                $errorDescription = request()->get('error_description', 'Unknown error');
                
                Log::error('Google OAuth Callback Error:', [
                    'error' => $error,
                    'description' => $errorDescription
                ]);
                
                $route = session('google_oauth_type') === 'registration' ? 'register' : 'login';
                return redirect()->route($route)->with('error', 'Google authentication was cancelled or failed. Please try again.');
            }

            // Get user from Google
            $googleUser = Socialite::driver('google')->user();
            $isRegistration = session('google_oauth_type') === 'registration';

            Log::info('Google OAuth User Data:', [
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'id' => $googleUser->getId(),
                'type' => $isRegistration ? 'registration' : 'login'
            ]);            // Check if email domain is @diu.edu.bd
            if (!str_ends_with($googleUser->getEmail(), '@diu.edu.bd')) {
                Log::warning('Non-DIU email attempted Google OAuth: ' . $googleUser->getEmail());
                $route = $isRegistration ? 'register' : 'login';
                $message = 'Use university email';
                return redirect()->route($route)->with('error', $message);
            }

            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                if ($isRegistration) {
                    // User already exists but trying to register
                    return redirect()->route('login')->with('error', 'An account with this email already exists. Please login instead.');
                }

                // User exists, update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->getId();
                    $user->save();
                }

                // Check if user email is verified
                if (!$user->email_verified) {
                    Log::info('User attempting login with unverified email: ' . $user->email);
                    return redirect()->route('login')->with('error', 'Please verify your email address before logging in. Check your inbox for the verification link.');
                }

                // User is verified, login directly
                Auth::login($user);

                Log::info('Existing user logged in via Google: ' . $user->email);

                // Redirect to appropriate dashboard based on role
                if ($user->role === 'instructor') {
                    return redirect()->route('instructor.dashboard')->with('success', 'Welcome back! You have been successfully logged in.');
                } else {
                    return redirect()->route('student.dashboard')->with('success', 'Welcome back! You have been successfully logged in.');
                }
            } else {
                if (!$isRegistration) {
                    // User doesn't exist but trying to login
                    return redirect()->route('register')->with('error', 'No account found with this email. Please register first.');
                }

                // Determine role based on email pattern
                $email = $googleUser->getEmail();
                $emailUsername = explode('@', $email)[0];

                // Check if it's student format: abu15-4716 or similar patterns
                if (preg_match('/^[a-zA-Z]+\d+-\d+$/', $emailUsername)) {
                    $role = 'student';
                } else {
                    $role = 'instructor';
                }

                Log::info('Creating new user via Google OAuth', [
                    'email' => $email,
                    'role' => $role,
                    'pattern' => $emailUsername
                ]);

                // Create new user with email verification required
                $user = User::create([
                    'first_name' => $googleUser->getName() ? explode(' ', $googleUser->getName())[0] : 'User',
                    'last_name' => $googleUser->getName() && count(explode(' ', $googleUser->getName())) > 1 ?
                        explode(' ', $googleUser->getName())[1] : '',
                    'email' => $googleUser->getEmail(),
                    'email_verified' => false, // Require email verification for Google OAuth
                    'email_verified_at' => null,
                    'password' => Hash::make(Str::random(16)), // Random password
                    'role' => $role,
                    'user_id' => null, // No auto-generation, user will set manually in profile
                    'student_id_update_count' => 0,
                    'google_id' => $googleUser->getId(),
                ]);

                // Send email verification link for Google OAuth users
                $linkSent = false;
                try {
                    // Generate verification token
                    $verification = EmailVerification::generateToken($user->email);
                    Log::info('Verification token generated for ' . $user->email . ': ' . $verification->token);

                    $this->sendVerificationLinkEmail($user->email, $verification->token);
                    $linkSent = true;
                    Log::info('Email verification link sent to Google OAuth user: ' . $user->email);
                } catch (\Exception $e) {
                    Log::error('Failed to send verification link to ' . $user->email . ': ' . $e->getMessage());
                    Log::error('Verification error details: ' . $e->getFile() . ':' . $e->getLine());
                    // Don't fail the registration
                }

                // Don't login immediately, redirect to email verification notice
                Log::info('New user created via Google OAuth, email verification required: ' . $user->email);

                // Clear session
                session()->forget('google_oauth_type');

                if ($linkSent) {
                    return redirect()->route('login')
                        ->with('success', 'Account created successfully! Please check your email (' . $user->email . ') and click the verification link to activate your account.')
                        ->with('email', $user->email);
                } else {
                    return redirect()->route('register')
                        ->with('error', 'Account created but failed to send verification email. Please contact support.');
                }
            }
        } catch (\Exception $e) {
            Log::error('Google OAuth Error: ' . $e->getMessage());
            Log::error('Google OAuth Stack Trace: ' . $e->getTraceAsString());

            $route = session('google_oauth_type') === 'registration' ? 'register' : 'login';
            return redirect()->route($route)->with('error', 'Google authentication failed. Please try again.');
        }
    }

    /**
     * Redirect to GitHub OAuth for Registration
     */
    public function redirectToGitHubForRegistration()
    {
        try {
            Log::info('GitHub OAuth Registration initiated');

            // Store that this is a registration request
            session(['github_oauth_type' => 'registration']);

            // Check if GitHub driver is properly configured
            $githubConfig = config('services.github');
            Log::info('GitHub Config Check:', [
                'client_id' => $githubConfig['client_id'] ?? 'missing',
                'redirect' => $githubConfig['redirect'] ?? 'missing',
                'has_secret' => !empty($githubConfig['client_secret'])
            ]);

            // Use Laravel Socialite built-in method with account selection
            $driver = Socialite::driver('github');

            // Get the redirect URL and modify it to force account selection
            $redirectResponse = $driver->redirect();
            $redirectUrl = $redirectResponse->getTargetUrl();

            // Add account selection parameters
            if (strpos($redirectUrl, '?') !== false) {
                $redirectUrl .= '&login=';
            } else {
                $redirectUrl .= '?login=';
            }

            Log::info('GitHub OAuth Registration URL with account selection: ' . $redirectUrl);

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            Log::error('GitHub OAuth Registration Redirect Error: ' . $e->getMessage());
            Log::error('GitHub OAuth Error Stack Trace: ' . $e->getTraceAsString());
            return redirect()->route('register')->with('error', 'GitHub registration failed: ' . $e->getMessage());
        }
    }

    /**
     * Redirect to GitHub OAuth for Login
     */
    public function redirectToGitHub()
    {
        try {
            Log::info('GitHub OAuth Login initiated');

            // Store that this is a login request
            session(['github_oauth_type' => 'login']);

            // Check if GitHub driver is properly configured
            $githubConfig = config('services.github');
            Log::info('GitHub Config Check:', [
                'client_id' => $githubConfig['client_id'] ?? 'missing',
                'redirect' => $githubConfig['redirect'] ?? 'missing',
                'has_secret' => !empty($githubConfig['client_secret'])
            ]);

            // Use Laravel Socialite built-in method with account selection
            $driver = Socialite::driver('github');

            // Get the redirect URL and modify it to force account selection
            $redirectResponse = $driver->redirect();
            $redirectUrl = $redirectResponse->getTargetUrl();

            // Add account selection parameters
            if (strpos($redirectUrl, '?') !== false) {
                $redirectUrl .= '&login=';
            } else {
                $redirectUrl .= '?login=';
            }

            Log::info('GitHub OAuth Login URL with account selection: ' . $redirectUrl);

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            Log::error('GitHub OAuth Redirect Error: ' . $e->getMessage());
            Log::error('GitHub OAuth Error Stack Trace: ' . $e->getTraceAsString());
            return redirect()->route('login')->with('error', 'GitHub login failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle GitHub OAuth Callback
     */
    public function handleGitHubCallback()
    {
        try {
            // Temporarily disable state verification for testing
            // Clear any state from session
            session()->forget('github_oauth_state');

            $githubUser = Socialite::driver('github')->user();
            $isRegistration = session('github_oauth_type') === 'registration';

            Log::info('GitHub OAuth User Data:', [
                'email' => $githubUser->getEmail(),
                'name' => $githubUser->getName(),
                'nickname' => $githubUser->getNickname(),
                'id' => $githubUser->getId(),
                'type' => $isRegistration ? 'registration' : 'login'
            ]);

            // GitHub might not provide email, so we need to handle this case
            if (!$githubUser->getEmail()) {
                $route = $isRegistration ? 'register' : 'login';
                return redirect()->route($route)->with('error', 'GitHub account must have a public email address. Please make your email public in GitHub settings and try again.');
            }

            // For GitHub OAuth, allow any email domain (remove university email restriction)
            Log::info('GitHub OAuth attempted with email: ' . $githubUser->getEmail());

            // Check if user already exists
            $user = User::where('email', $githubUser->getEmail())->first();

            if ($user) {
                if ($isRegistration) {
                    // User already exists but trying to register
                    return redirect()->route('login')->with('error', 'An account with this email already exists. Please login instead.');
                }

                // User exists, update github_id if not set
                if (!$user->github_id) {
                    $user->github_id = $githubUser->getId();
                    $user->github_username = $githubUser->getNickname();
                }

                // Auto-verify GitHub OAuth users
                if (!$user->email_verified) {
                    $user->email_verified = true;
                    $user->email_verified_at = now();
                }

                $user->save();

                // User is verified, login directly
                Auth::login($user);

                Log::info('Existing user logged in via GitHub: ' . $user->email);

                // Redirect to appropriate dashboard based on role
                if ($user->role === 'instructor') {
                    return redirect()->route('instructor.dashboard')->with('success', 'Welcome back! You have been successfully logged in.');
                } else {
                    return redirect()->route('student.dashboard')->with('success', 'Welcome back! You have been successfully logged in.');
                }
            } else {
                if (!$isRegistration) {
                    // User doesn't exist but trying to login
                    return redirect()->route('register')->with('error', 'No account found with this email. Please register first.');
                }

                // Determine role based on email pattern
                $email = $githubUser->getEmail();
                $emailUsername = explode('@', $email)[0];

                // For GitHub OAuth users, determine role based on email pattern
                // If email ends with @diu.edu.bd, use pattern matching
                // Otherwise, default to 'student' role
                if (str_ends_with($email, '@diu.edu.bd')) {
                    // Check if it's student format: abu15-4716 or similar patterns
                    if (preg_match('/^[a-zA-Z]+\d+-\d+$/', $emailUsername)) {
                        $role = 'student';
                    } else {
                        $role = 'instructor';
                    }
                } else {
                    // For non-DIU emails (GitHub OAuth), default to student
                    // User can change role later in profile settings
                    $role = 'student';
                }

                Log::info('Creating new user via GitHub OAuth', [
                    'email' => $email,
                    'role' => $role,
                    'pattern' => $emailUsername,
                    'github_username' => $githubUser->getNickname()
                ]);

                // Create new user (GitHub OAuth - direct activation)
                $user = User::create([
                    'first_name' => $githubUser->getName() ? explode(' ', $githubUser->getName())[0] : ($githubUser->getNickname() ?: 'User'),
                    'last_name' => $githubUser->getName() && count(explode(' ', $githubUser->getName())) > 1 ?
                        explode(' ', $githubUser->getName())[1] : '',
                    'email' => $githubUser->getEmail(),
                    'email_verified' => true, // GitHub OAuth users are auto-verified
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(16)), // Random password
                    'role' => $role,
                    'user_id' => null, // No auto-generation, user will set manually in profile
                    'student_id_update_count' => 0,
                    'github_id' => $githubUser->getId(),
                    'github_username' => $githubUser->getNickname(),
                ]);

                // Login immediately for GitHub OAuth
                Auth::login($user);

                Log::info('New user created and logged in via GitHub OAuth: ' . $user->email);

                // Clear session
                session()->forget('github_oauth_type');

                // Redirect to appropriate dashboard based on role
                if ($user->role === 'instructor') {
                    return redirect()->route('instructor.dashboard')->with('success', 'Successfully registered and logged in via GitHub!');
                } else {
                    return redirect()->route('student.dashboard')->with('success', 'Successfully registered and logged in via GitHub!');
                }
            }
        } catch (\Exception $e) {
            Log::error('GitHub OAuth Error: ' . $e->getMessage());
            Log::error('GitHub OAuth Stack Trace: ' . $e->getTraceAsString());

            $route = session('github_oauth_type') === 'registration' ? 'register' : 'login';
            return redirect()->route($route)->with('error', 'GitHub authentication failed. Please try again.');
        }
    }

    /**
     * Send welcome email to new users
     */
    private function sendWelcomeEmail($user)
    {
        $data = [
            'user' => $user,
            'loginUrl' => route('dashboard'),
            'supportEmail' => 'support@diu.edu.bd'
        ];

        try {
            Log::info('Attempting to send welcome email to: ' . $user->email);

            Mail::send('emails.welcome', $data, function ($message) use ($user) {
                $message->to($user->email, $user->first_name . ' ' . $user->last_name)
                    ->subject('Welcome to InsightEdu - Your Account is Ready!')
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info('Welcome email sent successfully to: ' . $user->email);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email to ' . $user->email . ': ' . $e->getMessage());
            Log::error('Mail error stack trace: ' . $e->getTraceAsString());
            // Don't throw the exception, just log it - email failure shouldn't break registration
            return false;
        }
    }

    /**
     * Generate User ID based on role
     */
    private function generateUserId($role)
    {
        if ($role === 'student') {
            // Generate student ID format: 221-15-4716
            $year = date('y');
            $semester = '15'; // Default semester
            $roll = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            return "{$year}1-{$semester}-{$roll}";
        } else {
            // Generate instructor ID format: EMP001
            $lastInstructor = User::where('role', 'instructor')
                ->where('user_id', 'like', 'EMP%')
                ->orderBy('user_id', 'desc')
                ->first();

            if ($lastInstructor) {
                $lastNumber = (int) substr($lastInstructor->user_id, 3);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            return 'EMP' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        }
    }
}
