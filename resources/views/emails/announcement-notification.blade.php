<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Announcement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #ffffff;
            padding: 30px 20px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 10px 10px;
            font-size: 14px;
            color: #6b7280;
        }
        .announcement-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .course-info {
            background: #dbeafe;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .btn {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
        .btn:hover {
            background: #2563eb;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
        h2 {
            color: #1f2937;
            margin-top: 0;
        }
        .meta {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📢 New Announcement</h1>
        <p>You have received a new announcement from your course</p>
    </div>

    <div class="content">
        <p>Hello <strong>{{ $student->name }}</strong>,</p>
        
        <p>Your instructor <strong>{{ $instructor->name }}</strong> has posted a new announcement in your course.</p>

        <div class="course-info">
            <strong>Course:</strong> {{ $course->title }}
        </div>

        <div class="announcement-card">
            <h2>{{ $announcement->title }}</h2>
            <div class="meta">
                Posted on {{ $announcement->created_at->format('F j, Y \a\t g:i A') }}
            </div>
            <div class="content">
                {!! $announcement->content !!}
            </div>
        </div>

        <p>To view this announcement and participate in any discussions, please visit your course dashboard.</p>
        
        <a href="{{ url('/announcements/' . $announcement->id) }}" class="btn">View Announcement</a>

        <p>Best regards,<br>
        <strong>InsightEdu Team</strong></p>
    </div>

    <div class="footer">
        <p>This email was sent to you because you are enrolled in {{ $course->title }}.</p>
        <p>If you have any questions, please contact your instructor or our support team.</p>
        <p>&copy; {{ date('Y') }} InsightEdu. All rights reserved.</p>
    </div>
</body>
</html>
