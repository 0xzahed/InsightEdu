<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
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
            $request->session()->regenerate();
            // Redirect based on user role
            if (Auth::user()->role === 'student') {
                return redirect()->route('student.dashboard');
            } elseif (Auth::user()->role === 'instructor') {
                return redirect()->route('instructor.dashboard');
            }
            return redirect()->intended('/');
        }
        return back()->withErrors([
            'email' => 'Invalid credentials for the selected role.',
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.registration');
    }

    public function register(Request $request)
    {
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
            // Create the user
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'user_id' => $userId,
            ]);

            // Success response
            return redirect()->route('login')->with('success', 'Registration successful! Please login with your credentials.');
            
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
}
