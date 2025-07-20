<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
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

        .otp-code {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 8px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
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

        .btn {
            display: inline-block;
            background: #4f46e5;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">🎓 InsightEdu</div>
            <p>DIU - Email Verification</p>
        </div>

        <h2>Welcome to InsightEdu!</h2>

        <p>Thank you for registering with InsightEdu - Course Management System. To complete your registration, please use the verification code below:</p>

        <div class="otp-code">
            <?php echo e($otp); ?>

        </div>

        <div class="info">
            <h3>📧 Verification Instructions:</h3>
            <ul>
                <li>Enter this 6-digit code on the verification page</li>
                <li>This code is valid for <strong>10 minutes</strong></li>
                <li>Do not share this code with anyone</li>
                <li>If you didn't request this, please ignore this email</li>
            </ul>
        </div>

        <div class="warning">
            <strong>⚠️ Security Note:</strong> This verification code is only valid for 10 minutes from the time it was sent. For your security, please do not share this code with anyone.
        </div>

        <p>If you're having trouble with verification, please contact our support team.</p>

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

</html><?php /**PATH D:\Course_management_system\course-management-system\resources\views/emails/otp-verification.blade.php ENDPATH**/ ?>