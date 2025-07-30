<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to InsightEdu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome-text {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 14px;
            color: #666;
        }

        .role-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: bold;
            text-transform: capitalize;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">🎓 InsightEdu</div>
            <p>Daffodil International University</p>
        </div>

        <div class="content">
            <h2 class="welcome-text">Welcome to InsightEdu, {{ $user->first_name }}!</h2>

            <p>Congratulations! Your account has been successfully created using your
                @if($user->google_id)
                Google account
                @elseif($user->github_id)
                GitHub account (@{{ $user->github_username }})
                @else
                account
                @endif
                . You're now part of the InsightEdu learning community at Daffodil International University.</p>

            <div class="info-box">
                <h3>Your Account Details:</h3>
                <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Role:</strong> <span class="role-badge">{{ $user->role }}</span></p>
                <p><strong>User ID:</strong> {{ $user->user_id }}</p>
                @if($user->github_username)
                <p><strong>GitHub:</strong> @{{ $user->github_username }}</p>
                @endif
                <p><strong>Registration Date:</strong> {{ $user->created_at->format('F j, Y') }}</p>
            </div>

            <p>You can now access all the features available for {{ $user->role }}s including:</p>

            @if($user->role === 'student')
            <ul>
                <li>📚 Access course materials and assignments</li>
                <li>📝 Submit assignments and take exams</li>
                <li>📊 View grades and progress reports</li>
                <li>💬 Participate in discussions</li>
                <li>📅 Check class schedules and announcements</li>
            </ul>
            @else
            <ul>
                <li>👥 Manage students and courses</li>
                <li>📋 Create and grade assignments</li>
                <li>📊 View analytics and reports</li>
                <li>📢 Send announcements</li>
                <li>💾 Upload course materials</li>
            </ul>
            @endif

            <div style="text-align: center;">
                <a href="{{ $loginUrl }}" class="btn">Access Your Dashboard</a>
            </div>

            <div class="info-box">
                <h3>📋 Getting Started:</h3>
                <ol>
                    <li>Complete your profile information</li>
                    <li>Explore the dashboard features</li>
                    <li>Join your assigned courses</li>
                    @if($user->role === 'student')
                    <li>Check for new assignments and announcements</li>
                    @else
                    <li>Set up your courses and add materials</li>
                    @endif
                </ol>
            </div>

            <p><strong>Security Note:</strong> Your account was created using Google OAuth authentication. You can sign in anytime using your @diu.edu.bd Google account.</p>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">

            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>

            <p>Best regards,<br>
                <strong>The InsightEdu Team</strong><br>
                Daffodil International University
            </p>
        </div>

        <div class="footer">
            <p>
                📧 <strong>Support:</strong> <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a><br>
                🌐 <strong>Website:</strong> <a href="https://diu.edu.bd">diu.edu.bd</a><br>
                📍 <strong>Address:</strong> Dhanmondi, Dhaka-1207, Bangladesh
            </p>

            <p style="margin-top: 20px; font-size: 12px; color: #999;">
                This is an automated email. Please do not reply to this message.<br>
                © {{ date('Y') }} Daffodil International University. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>