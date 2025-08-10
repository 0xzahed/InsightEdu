<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public registration
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => ['required','email','regex:/@diu\.edu\.bd$/','unique:users,email'],
            'password'   => 'required|confirmed|min:6|max:32',
            'role'       => 'required|in:student,instructor',
            'student_id' => 'required_if:role,student|string|max:50|unique:users,user_id',
            'employee_id'=> 'required_if:role,instructor|string|max:50|unique:users,user_id',
        ];
    }

    public function messages(): array
    {
        return [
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
            'student_id.required_if' => 'Student ID is required for students.',
            'student_id.unique' => 'This Student ID is already registered.',
            'student_id.max' => 'Student ID must not exceed 50 characters.',
            'employee_id.required_if' => 'Employee ID is required for instructors.',
            'employee_id.unique' => 'This Employee ID is already registered.',
            'employee_id.max' => 'Employee ID must not exceed 50 characters.',
        ];
    }
}
