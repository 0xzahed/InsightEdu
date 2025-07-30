<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = App\Models\User::where('email', 'abu15-4716@diu.edu.bd')->first();
if ($user && !$user->email_verified) {
    $verification = App\Models\EmailVerification::where('email', $user->email)->first();
    if ($verification) {
        echo "Manual Verification Link:\n";
        echo "http://127.0.0.1:8000/email/verify-link/{$verification->token}\n";
        echo "\nCopy this link and paste in browser to verify your email.\n";
    } else {
        echo "No verification token found\n";
    }
} else {
    if (!$user) {
        echo "User not found\n";
    } else {
        echo "User already verified\n";
    }
}
