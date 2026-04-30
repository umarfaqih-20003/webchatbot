<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('../css/login.css') }}">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-text">
                    <h2>Login</h2>
                </div>
            </div>
            <div class="login-body">
                @if(session('error'))
                    <p style="color: red; margin-bottom: 10px;">{{ session('error') }}</p>
                @endif
                @if(session('success'))
                    <p style="color: green; margin-bottom: 10px;">{{ session('success') }}</p>
                @endif
                <form action="{{ url('/login') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="email">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="password">
                        <input type="password" name="password" placeholder="Password" required>
                        <p><a href="/forgot-password">Forgot password?</a></p>
                    </div>
                    <div class="login-footer">
                        <button type="submit" class="btn-submit">Submit</button>
                    </div>
                </form>

                <div class="divider">
                    <span>OR</span>
                </div>

                <div class="guest-login">
                    <form action="{{ route('login.guest') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-guest">Login as Guest</button>
                    </form>
                </div>

                <div class="register">
                    <p>Don't have an account? <a href="/register">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>