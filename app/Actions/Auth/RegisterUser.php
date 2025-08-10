<?php

namespace App\Actions\Auth;

use App\Models\EmailVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterUser
{
    /**
     * Prepare registration: store data in session & send verification link.
     * Returns array with 'email' on success.
     */
    public function handle(array $data, callable $sendVerificationLink): array
    {
        // Determine user id based on role
        $userId = $data['role'] === 'student' ? $data['student_id'] : $data['employee_id'];

        // Put hashed password & cleaned structure into session (defer user creation)
        session([
            'registration_data' => [
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'      => $data['email'],
                'password'   => Hash::make($data['password']),
                'role'       => $data['role'],
                'user_id'    => $userId,
                'student_id' => $data['role'] === 'student' ? $data['student_id'] : null,
                'employee_id'=> $data['role'] === 'instructor' ? $data['employee_id'] : null,
            ]
        ]);

        // Generate verification token
        $verification = EmailVerification::generateToken($data['email']);

        // Send verification link via provided callback (so controller owns side-effect wiring)
        $sendVerificationLink($data['email'], $verification->token);

        // Store email for verify screen
        session(['verification_email' => $data['email']]);

        Log::info('Registration data staged & verification dispatched', ['email' => $data['email']]);

        return ['email' => $data['email']];
    }
}
