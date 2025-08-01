<?php

require_once 'vendor/autoload.php';

use Google\Client as Google_Client;

echo "=== Google OAuth Refresh Token Generator ===\n\n";

// Initialize Google Client
$client = new Google_Client();
$client->setClientId('927340627536-p75u22ldvqd6pi1vnds04pfh1sud1p77.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://127.0.0.1:8000/google/callback');
$client->setAccessType('offline');
$client->setApprovalPrompt('force');
$client->addScope('https://www.googleapis.com/auth/drive');

// Check if we have authorization code
if (isset($argv[1]) && !empty($argv[1])) {
    // Exchange authorization code for tokens
    $authCode = $argv[1];
    echo "🔄 Exchanging authorization code for tokens...\n";
    
    try {
        $tokenResponse = $client->fetchAccessTokenWithAuthCode($authCode);
        
        if (isset($tokenResponse['error'])) {
            echo "❌ Error: " . $tokenResponse['error_description'] . "\n";
            exit(1);
        }
        
        if (isset($tokenResponse['refresh_token'])) {
            echo "✅ Success! Here's your refresh token:\n\n";
            echo "REFRESH_TOKEN: " . $tokenResponse['refresh_token'] . "\n\n";
            
            echo "📋 Add this to your .env file:\n";
            echo "GOOGLE_REFRESH_TOKEN=" . $tokenResponse['refresh_token'] . "\n\n";
            
            // Also show access token for testing
            if (isset($tokenResponse['access_token'])) {
                echo "📝 Access Token (for testing): " . substr($tokenResponse['access_token'], 0, 50) . "...\n";
            }
            
        } else {
            echo "⚠️  No refresh token received. Make sure you revoke previous access and try again.\n";
            echo "🔗 Revoke access at: https://myaccount.google.com/permissions\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
    
} else {
    // Generate authorization URL
    echo "🔗 Step 1: Visit this URL to authorize the application:\n\n";
    $authUrl = $client->createAuthUrl();
    echo $authUrl . "\n\n";
    
    echo "📋 Step 2: After authorization, copy the authorization code from the URL\n";
    echo "💡 The code will be in the URL parameter 'code=...'\n\n";
    
    echo "🚀 Step 3: Run this script again with the authorization code:\n";
    echo "php get_refresh_token.php YOUR_AUTHORIZATION_CODE\n\n";
    
    echo "📌 Example:\n";
    echo "php get_refresh_token.php 4/0AX4XfWjK2...\n\n";
    
    echo "⚠️  Important: Make sure to revoke any existing access first at:\n";
    echo "https://myaccount.google.com/permissions\n";
}

echo "\n=== Notes ===\n";
echo "• The authorization URL will redirect to: http://127.0.0.1:8000/google/callback\n";
echo "• You can ignore any 'site can't be reached' error - just copy the code from URL\n";
echo "• Refresh token is needed only once for permanent access\n";
echo "• Keep your refresh token secure - don't share it publicly\n\n";
