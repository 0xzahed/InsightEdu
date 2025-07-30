<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/debug/google-url', function () {
    try {
        $driver = Socialite::driver('google');

        return response()->json([
            'config' => config('services.google'),
            'app_url' => config('app.url'),
            'expected_callback' => config('services.google.redirect')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'config' => config('services.google')
        ]);
    }
});
