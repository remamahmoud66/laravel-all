<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .welcome-card {
            max-width: 650px;
            margin: 60px auto;
            padding: 35px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 4px 18px #00000012;
            text-align: center;
        }

        .welcome-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 24px;
        }

        .welcome-actions a {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <h1>Welcome to {{ config('app.name', 'Laravel') }}</h1>
        <p>Sign in to continue to the application.</p>

        <div class="welcome-actions">
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</body>
</html>