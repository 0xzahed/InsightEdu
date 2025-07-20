<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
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
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 10px;
        }

        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #10b981;
            margin: 20px 0;
        }

        .warning {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #f59e0b;
            margin: 20px 0;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }

        .token-text {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 14px;
            word-break: break-all;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">🔒 InsightEdu</div>
            <p>Password Reset Request</p>
        </div>

        <h2>Reset Your Password</h2>

        <p>You have requested to reset your password for your InsightEdu account. Click the button below to reset your password:</p>

        <div style="text-align: center;">
            <a href="<?php echo e(url('/reset-password/' . $token . '?email=' . urlencode($email))); ?>" class="reset-button">
                Reset Password
            </a>
        </div>

        <div class="info">
            <h3>🔑 Reset Instructions:</h3>
            <ul>
                <li>Click the "Reset Password" button above</li>
                <li>You will be redirected to a secure page</li>
                <li>Enter your new password</li>
                <li>This link is valid for <strong>60 minutes</strong></li>
            </ul>
        </div>

        <div class="warning">
            <strong>⚠️ Security Note:</strong> This password reset link will expire in 60 minutes. If you didn't request this password reset, please ignore this email and your password will remain unchanged.
        </div>

        <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
        <div class="token-text">
            <?php echo e(url('/reset-password/' . $token . '?email=' . urlencode($email))); ?>

        </div>

        <p>If you're having trouble resetting your password, please contact our support team.</p>

        <div class="footer">
            <p><strong>InsightEdu - Daffodil International University</strong></p>
            <p>Course Management System</p>
            <p>This is an automated email. Please do not reply to this message.</p>
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #e5e7eb;">
            <p style="font-size: 12px; color: #9ca3af;">
                © <?php echo e(date('Y')); ?> InsightEdu - Daffodil International University. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/emails/password-reset.blade.php ENDPATH**/ ?>