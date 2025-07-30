<?php

namespace App\Http\Controllers;

use App\Services\EmailService;
use App\Models\User;
use App\Models\EmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Send verification email to specific user
     */
    public function sendVerificationEmail(Request $request)
    {
        $email = $request->input('email');

        if (!$email) {
            return back()->with('error', 'Email address is required.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->with('error', 'User not found with email: ' . $email);
        }

        if ($user->email_verified) {
            return back()->with('info', 'Email already verified for: ' . $email);
        }

        $success = $this->emailService->sendVerificationEmail($email);

        if ($success) {
            return back()->with('success', 'Verification email sent successfully to: ' . $email);
        } else {
            return back()->with('error', 'Failed to send verification email to: ' . $email);
        }
    }
}
