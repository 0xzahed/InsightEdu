<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope('https://www.googleapis.com/auth/drive');
        $client->setAccessType('offline');
        $client->setApprovalPrompt('force');

        $authUrl = $client->createAuthUrl();
        return redirect($authUrl);
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');

        if ($request->has('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($request->get('code'));

            if (isset($token['refresh_token'])) {
                return response()->json([
                    'success' => true,
                    'refresh_token' => $token['refresh_token'],
                    'message' => 'Copy this refresh token to your .env file as GOOGLE_REFRESH_TOKEN'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No refresh token received. Try again or revoke access and retry.',
                    'token' => $token
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'No authorization code received'
        ]);
    }
}
