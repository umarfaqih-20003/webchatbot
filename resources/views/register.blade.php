<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('../css/register.css') }}">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-text">
                    <h2>Register</h2>
                </div>
            </div>
            <div class="login-body">
                @if($errors->any())
                    <div style="color: red; margin-bottom: 10px;">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ url('/register') }}" method="POST">
                    @csrf
                    <div class="name">
                        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
                    </div>
                    <div class="email">
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    <div class="password">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="confirm-password">
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                    </div>
                    <div class="login-footer">
                        <div class="submit">
                            <button type="submit" class="submit">Submit</button>
                        </div>
                    </div>
                </form>
                <div class="register">
                    <p>Already have an account? <a href="/login">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>