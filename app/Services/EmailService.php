<?php

namespace App\Services;

use App\Models\EmailVerification;
use App\Mail\EmailVerificationLink;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Send verification email
     */
    public function sendVerificationEmail($email)
    {
        try {
            // Generate verification token
            $verification = EmailVerification::generateToken($email);

            // Create verification URL
            $verificationUrl = route('email.verify.link', ['token' => $verification->token]);

            Log::info('Sending verification email to: ' . $email);
            Log::info('Verification URL: ' . $verificationUrl);

            // Send email
            Mail::to($email)->send(new EmailVerificationLink($email, $verificationUrl));

            Log::info('Verification email sent successfully to: ' . $email);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send verification email to ' . $email . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send welcome email after verification
     */
    public function sendWelcomeEmail($user)
    {
        try {
            // You can create a WelcomeMail class later
            Log::info('Welcome email would be sent to: ' . $user->email);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email: ' . $e->getMessage());
            return false;
        }
    }
}
