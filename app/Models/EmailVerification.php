<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EmailVerification extends Model
{
    protected $fillable = [
        'email',
        'otp',
        'token', // Add token field for link-based verification
        'expires_at',
        'is_verified'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_verified' => 'boolean'
    ];

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function isValid()
    {
        return !$this->is_verified && !$this->isExpired();
    }

    public static function generateOTP($email)
    {
        // Delete old OTPs for this email
        self::where('email', $email)->delete();

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create new OTP record
        return self::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10), // 10 minutes expiry
            'is_verified' => false
        ]);
    }

    public static function generateToken($email)
    {
        // Delete old tokens for this email
        self::where('email', $email)->delete();

        // Generate secure verification token
        $token = bin2hex(random_bytes(32));

        // Create new token record
        return self::create([
            'email' => $email,
            'token' => $token,
            'expires_at' => Carbon::now()->addHours(24), // 24 hours expiry for links
            'is_verified' => false
        ]);
    }

    public static function verifyToken($token)
    {
        $verification = self::where('token', $token)
            ->where('is_used', false)
            ->first();

        if (!$verification || $verification->isExpired()) {
            return false;
        }

        $verification->update([
            'is_verified' => true,
            'is_used' => true
        ]);
        return $verification->email;
    }
}
