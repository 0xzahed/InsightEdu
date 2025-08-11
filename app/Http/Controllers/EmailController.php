<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationLink;

class EmailController extends Controller
{
    /**
     * Manual resend verification link (admin / support tool)
     */
    public function sendVerificationEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = $request->email;

        $user = User::where('email', $email)->first();
        if (!$user) return back()->with('error', 'User not found: '.$email);
        if ($user->email_verified) return back()->with('info', 'Already verified: '.$email);

        // (Re)generate token record
        $token = Str::random(64);
        EmailVerification::updateOrCreate(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        try {
            $verificationUrl = route('email.verify.link', ['token' => $token]);
            Log::info("Manual resend: sending verification link", ['email'=>$email,'url'=>$verificationUrl]);
            Mail::to($email)->send(new EmailVerificationLink($email, $verificationUrl));
            return back()->with('success', 'Verification link sent to '.$email);
        } catch (\Throwable $e) {
            Log::error('Verification link send failed', ['email'=>$email,'error'=>$e->getMessage()]);
            return back()->with('error', 'Failed to send verification link.');
        }
    }
}
