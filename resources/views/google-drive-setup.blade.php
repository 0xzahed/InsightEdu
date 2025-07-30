<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Drive Setup - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-cloud text-2xl text-blue-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Google Drive Setup</h1>
                <p class="text-gray-600">Configure Google Drive integration for course materials</p>
            </div>

            <div class="space-y-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-blue-900 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Setup Instructions
                    </h2>
                    <ol class="list-decimal list-inside space-y-2 text-blue-800">
                        <li>Click the "Authorize Google Drive" button below</li>
                        <li>Sign in with your Google account</li>
                        <li>Grant permissions for InsightEdu to access your Google Drive</li>
                        <li>Copy the refresh token and add it to your .env file</li>
                    </ol>
                </div>

                <div class="text-center">
                    <a href="{{ route('google.authorize') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fab fa-google mr-3"></i>
                        Authorize Google Drive
                    </a>
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Current Configuration</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Client ID:</span>
                            <span class="font-mono text-gray-900">{{ config('services.google.client_id') ? '✓ Configured' : '✗ Not set' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Client Secret:</span>
                            <span class="font-mono text-gray-900">{{ config('services.google.client_secret') ? '✓ Configured' : '✗ Not set' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Refresh Token:</span>
                            <span class="font-mono text-gray-900">{{ config('services.google.refresh_token') ? '✓ Configured' : '✗ Not set' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Main Folder ID:</span>
                            <span class="font-mono text-gray-900">{{ config('services.google.folder_id') ?: 'Not set (will use root)' }}</span>
                        </div>
                    </div>
                </div>

                @if(config('services.google.refresh_token'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-green-900 mb-3">
                        <i class="fas fa-check-circle mr-2"></i>Integration Ready!
                    </h3>
                    <p class="text-green-800">
                        Google Drive is configured and ready to use. Course materials will be automatically
                        organized in folders named "[Course Code] - [Course Title]".
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('courses.manage') }}"
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Courses
                        </a>
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-3">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Setup Required
                    </h3>
                    <p class="text-yellow-800">
                        Please complete the authorization process to enable Google Drive integration.
                        Without this, you'll only be able to store files locally.
                    </p>
                </div>
                @endif

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Features</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            Automatic course folder creation
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            Organized file storage by course
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            Student access to course materials
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            Direct download from Google Drive
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            Public/private file sharing options
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>