<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use App\Models\User;

class PerformLogin
{
    /**
     * Attempt to authenticate and return the user or null.
     */
    public function handle(array $credentials, string $role): ?Authenticatable
    {
        $attempt = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $role,
        ];

        if (!Auth::attempt($attempt)) {
            return null;
        }

        /** @var User $user */
        $user = Auth::user();
        return $user;
    }
}
