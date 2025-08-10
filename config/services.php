<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', 'http://127.0.0.1:8000/oauth/callback'),
        'refresh_token' => env('GOOGLE_REFRESH_TOKEN'),
    'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
    // Optional: fixed folder for Exams (materials uploaded by instructors)
    'exams_folder_id' => env('GOOGLE_EXAMS_FOLDER_ID'),
    // Optional: fixed folder where instructor assignment files will be uploaded
    // Example: GOOGLE_ASSIGNMENTS_FOLDER_ID=19E0Xyps8MjUF6c3efI5-XTUVU2LRO3WH
    'assignments_folder_id' => env('GOOGLE_ASSIGNMENTS_FOLDER_ID'),
    // Optional: fixed folder where student assignment submissions will be uploaded
    // Example: GOOGLE_ASSIGNMENT_SUBMISSIONS_FOLDER_ID=1Ru7kmdp87ljBEHvXKgjFZje_soOHm4za
    'submissions_folder_id' => env('GOOGLE_ASSIGNMENT_SUBMISSIONS_FOLDER_ID'),
    // Folder for user profile photos (if provided) – explicit ID can be set via env.
    'profile_photos_folder_id' => env('GOOGLE_PROFILE_PHOTOS_FOLDER_ID', '13_WXclYZvvhj4UxpnhWakUtngnKmlxZu'),
    ],

    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => env('GITHUB_REDIRECT_URI'),
    ],

];
