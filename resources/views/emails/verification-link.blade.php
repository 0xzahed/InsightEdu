<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - InsightEdu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            color: #4F46E5;
            font-size: 24px;
            font-weight: bold;
        }

        .content {
            margin-bottom: 30px;
        }

        .verification-button {
            display: inline-block;
            background-color: #4F46E5;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }

        .verification-button:hover {
            background-color: #3730A3;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }

        .warning {
            background-color: #FEF3C7;
            border: 1px solid #F59E0B;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">📚 InsightEdu</div>
            <h1>Email Verification Required</h1>
        </div>

        <div class="content">
            <p>Hello,</p>

            <p>Thank you for registering with <strong>InsightEdu Course Management System</strong>!</p>

            <p>To complete your registration and activate your account, please verify your email address by clicking the button below:</p>

            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="verification-button">
                    ✅ Verify Your Email Address
                </a>
            </div>

            <div class="warning">
                <strong>⚠️ Important:</strong> This link will expire in 24 hours for security purposes.
            </div>

            <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
            <p style="word-break: break-all; background-color: #f8f9fa; padding: 10px; border-radius: 5px;">
                {{ $verificationUrl }}
            </p>

            <p>Once verified, you'll be able to:</p>
            <ul>
                <li>Access your personalized dashboard</li>
                <li>Enroll in courses</li>
                <li>Submit assignments</li>
                <li>Track your progress</li>
            </ul>
        </div>

        <div class="footer">
            <p><strong>Account Details:</strong></p>
            <p>📧 Email: {{ $email }}</p>
            <p>🏫 Institution: Daffodil International University</p>

            <hr style="margin: 20px 0;">

            <p>If you didn't create this account, please ignore this email.</p>
            <p>For support, contact us at: <a href="mailto:support@insightedu.diu.edu.bd">support@insightedu.diu.edu.bd</a></p>

            <p style="margin-top: 20px; color: #999; font-size: 12px;">
                © {{ date('Y') }} InsightEdu - Course Management System<br>
                Daffodil International University<br>
                This is an automated email, please do not reply.
            </p>
        </div>
    </div>
</body>

</html>