<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('../css/login.css') }}">
    <title>Forgot Password</title>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-text">
                    <h2>Forgot Password</h2>
                </div>
            </div>
            <div class="login-body">
                @if(session('error'))
                    <p style="color: red; margin-bottom: 10px;">{{ session('error') }}</p>
                @endif
                @if(session('success'))
                    <p style="color: green; margin-bottom: 10px;">{{ session('success') }}</p>
                @endif
                <form action="{{ url('/forgot-password') }}" method="POST">
                    @csrf
                    <div class="email">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="new-password">
                        <input type="password" name="password" placeholder="New Password" required>
                    </div>
                    <div class="confirm-new-password">
                        <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
                    </div>
                    <div class="login-footer">
                        <div class="submit">
                            <button type="submit" class="submit">Submit</button>
                        </div>
                    </div>
                </form>
                <div class="register">
                    <p>Remember your password? <a href="/login">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>