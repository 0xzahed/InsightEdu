<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google OAuth - Get Refresh Token</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">
                🔐 Google OAuth Refresh Token Generator
            </h1>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <h3 class="text-lg font-semibold mb-2">✅ Success! Your Refresh Token:</h3>
                    <div class="bg-green-50 p-4 rounded font-mono text-sm break-all">
                        <strong>GOOGLE_REFRESH_TOKEN=</strong>{{ session('refresh_token') }}
                    </div>
                    
                    <div class="mt-4">
                        <h4 class="font-semibold mb-2">📋 Next Steps:</h4>
                        <ol class="list-decimal list-inside space-y-1">
                            <li>Copy the refresh token above</li>
                            <li>Add it to your <code class="bg-gray-200 px-2 py-1 rounded">.env</code> file</li>
                            <li>Your Google Drive integration is ready!</li>
                        </ol>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <h3 class="text-lg font-semibold mb-2">❌ Error:</h3>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if(!session('success'))
                <div class="space-y-6">
                    <!-- Step 1 -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-blue-800 mb-4">📝 Step 1: Authorize Application</h3>
                        <p class="text-gray-700 mb-4">Click the button below to authorize your application with Google Drive:</p>
                        
                        @php
                            $client = new \Google\Client();
                            $client->setClientId(config('services.google.client_id'));
                            $client->setClientSecret(config('services.google.client_secret'));
                            $client->setRedirectUri(config('services.google.redirect'));
                            $client->setAccessType('offline');
                            $client->setApprovalPrompt('force');
                            $client->addScope('https://www.googleapis.com/auth/drive');
                            $authUrl = $client->createAuthUrl();
                        @endphp
                        
                        <a href="{{ $authUrl }}" 
                           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            🔗 Authorize Google Drive Access
                        </a>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-yellow-800 mb-4">⚡ Step 2: Grant Permissions</h3>
                        <p class="text-gray-700 mb-2">After clicking the authorize button:</p>
                        <ol class="list-decimal list-inside space-y-1 text-gray-700">
                            <li>Login to your Google account</li>
                            <li>Grant permissions to your application</li>
                            <li>You'll be automatically redirected back with your refresh token</li>
                        </ol>
                    </div>

                    <!-- Important Notes -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">ℹ️ Important Notes</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• This refresh token will give your app permanent access to Google Drive</li>
                            <li>• Keep the refresh token secure - don't share it publicly</li>
                            <li>• If you encounter errors, try revoking existing access first: 
                                <a href="https://myaccount.google.com/permissions" target="_blank" class="text-blue-600 hover:underline">Google Account Permissions</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Current Configuration -->
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-purple-800 mb-4">⚙️ Current Configuration</h3>
                        <div class="space-y-2 text-sm font-mono">
                            <div><strong>Client ID:</strong> {{ config('services.google.client_id') }}</div>
                            <div><strong>Redirect URI:</strong> {{ config('services.google.redirect') }}</div>
                            <div><strong>Scopes:</strong> Google Drive API</div>
                        </div>
                        
                        <div class="mt-4 p-4 bg-yellow-100 rounded-lg">
                            <h4 class="font-semibold text-yellow-800 mb-2">⚠️ If you get "redirect_uri_mismatch" error:</h4>
                            <ol class="text-sm text-yellow-700 space-y-1">
                                <li>1. Go to <a href="https://console.cloud.google.com/apis/credentials" target="_blank" class="underline">Google Cloud Console</a></li>
                                <li>2. Select your OAuth 2.0 Client ID</li>
                                <li>3. Add this exact URI to "Authorized redirect URIs": <code class="bg-yellow-200 px-1">{{ config('services.google.redirect') }}</code></li>
                                <li>4. Save and wait 5 minutes for changes to take effect</li>
                            </ol>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-8 text-center">
                <a href="{{ url('/') }}" class="text-blue-600 hover:underline">← Back to Application</a>
            </div>
        </div>
    </div>
</body>
</html>
