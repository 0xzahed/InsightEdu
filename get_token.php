<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$verification = \App\Models\EmailVerification::where('email', 'abu15-4716@diu.edu.bd')->latest()->first();

if ($verification) {
    echo "Verification link: http://localhost:8000/email/verify-link/" . $verification->token . "\n";
} else {
    echo "No verification token found\n";
}
