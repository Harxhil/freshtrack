<!DOCTYPE html>
<html>
<head>
    <title>Login | FreshTrack</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head> 
<body>

<div class="auth-bg">
    <div class="auth-wrapper">

        <div class="auth-card">
            <h2>Login</h2>
            <p>Enter your details to access your account</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email address" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button class="auth-btn">Sign in</button>
            </form>

            <div class="auth-footer">
                Don’t have an account?
                <a href="{{ route('register') }}">Sign up</a>
            </div>
        </div>

    </div>
</div>

</body>

</html>
