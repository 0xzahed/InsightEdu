<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check user and verification status
$user = App\Models\User::where('email', 'abu15-4716@diu.edu.bd')->first();

if (!$user) {
    echo "❌ User not found with email: abu15-4716@diu.edu.bd\n";
    exit;
}

if ($user->email_verified) {
    echo "✅ Email already verified for: abu15-4716@diu.edu.bd\n";
    echo "You can login at: http://127.0.0.1:8000/login\n";
    exit;
}

// Get or create verification token
$verification = App\Models\EmailVerification::where('email', $user->email)->first();

if (!$verification) {
    $verification = App\Models\EmailVerification::generateToken($user->email);
}

// Create verification link
$verificationUrl = "http://127.0.0.1:8000/email/verify-link/{$verification->token}";

echo "📧 Email verification status for: {$user->email}\n";
echo "User ID: {$user->id}\n";
echo "Email verified: " . ($user->email_verified ? 'Yes' : 'No') . "\n";
echo "Verification token exists: " . ($verification ? 'Yes' : 'No') . "\n";
echo "\n";
echo "🔗 Manual Verification Link:\n";
echo $verificationUrl . "\n";
echo "\n";
echo "📋 Instructions:\n";
echo "1. Copy the link above\n";
echo "2. Paste it in your browser\n";
echo "3. This will verify your email automatically\n";
echo "4. Then you can login at: http://127.0.0.1:8000/login\n";
