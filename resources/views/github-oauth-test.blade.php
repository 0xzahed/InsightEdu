<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GitHub OAuth Account Selection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px;
            background-color: #24292e;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #444;
        }

        .btn-github {
            background-color: #24292e;
        }

        .btn-github:hover {
            background-color: #2f363d;
        }

        .btn-select {
            background-color: #0366d6;
        }

        .btn-select:hover {
            background-color: #0256cc;
        }

        .section {
            margin: 20px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        h1 {
            color: #24292e;
        }

        h3 {
            color: #586069;
        }

        .info {
            background-color: #f6f8fa;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }

        .code {
            background-color: #f6f8fa;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 14px;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🐙 GitHub OAuth Account Selection Test</h1>

        <div class="info">
            <strong>উদ্দেশ্য:</strong> GitHub OAuth এ account selection option test করার জন্য এই page ব্যবহার করুন।
        </div>

        <div class="section">
            <h3>🔑 Normal GitHub OAuth (সাধারণ)</h3>
            <p>এই options গুলো সাধারণ GitHub OAuth flow ব্যবহার করে:</p>

            <a href="{{ route('github.login') }}" class="btn btn-github">
                🔐 GitHub Login (Normal)
            </a>

            <a href="{{ route('github.register') }}" class="btn btn-github">
                📝 GitHub Register (Normal)
            </a>
        </div>

        <div class="section">
            <h3>👥 GitHub OAuth with Account Selection (Account Select সহ)</h3>
            <p>এই options গুলো account selection force করে:</p>

            <a href="{{ route('github.select.login') }}" class="btn btn-select">
                🔐 GitHub Login (Select Account)
            </a>

            <a href="{{ route('github.select.register') }}" class="btn btn-select">
                📝 GitHub Register (Select Account)
            </a>
        </div>

        <div class="section">
            <h3>📊 Configuration Info</h3>
            <div class="code">
                <strong>GitHub Client ID:</strong> {{ config('services.github.client_id') }}<br>
                <strong>Redirect URI:</strong> {{ config('services.github.redirect') }}<br>
                <strong>App URL:</strong> {{ config('app.url') }}
            </div>
        </div>

        <div class="section">
            <h3>ℹ️ সাহায্য</h3>
            <p><strong>Normal vs Select Account এর পার্থক্য:</strong></p>
            <ul>
                <li><strong>Normal:</strong> যদি আপনি GitHub এ already logged in থাকেন, তাহলে সরাসরি authentication হবে</li>
                <li><strong>Select Account:</strong> GitHub এ account selection page দেখাবে, এমনকি logged in থাকলেও</li>
            </ul>

            <div class="info">
                <strong>টিপস:</strong> যদি account selection option না আসে, তাহলে:
                <ol>
                    <li>GitHub থেকে logout করুন</li>
                    <li>Browser cache clear করুন</li>
                    <li>"Select Account" button ব্যবহার করুন</li>
                </ol>
            </div>
        </div>

        <div class="section">
            <h3>🔗 অন্যান্য Links</h3>
            <a href="/" class="btn">🏠 Home</a>
            <a href="/login" class="btn">🔐 Login Page</a>
            <a href="/register" class="btn">📝 Register Page</a>
            <a href="/test-github-config" class="btn">⚙️ Config Test</a>
        </div>
    </div>
</body>

</html>