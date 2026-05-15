<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - InkSpire</title>
    <link rel="stylesheet" href="{{asset('css/create_account.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="welcome-panel">
            <h1>Welcome Back!</h1>
            <p>To keep connected with us please login with your personal info</p>
            <button class="sign-in-btn"><a href="{{route('Auth.login')}}" style="text-decoration: none;">SIGN IN</a></button>
        </div>
        <div class="signup-panel">
            <h2>Create Account</h2>
            <div class="social-login">
                <button class="social-btn"><i class="fab fa-facebook-f"></i></button>
                <button class="social-btn"><i class="fab fa-google-plus-g"></i></button>
                <button class="social-btn"><i class="fab fa-linkedin-in"></i></button>
            </div>
            <p class="or-text">or use your email for registration:</p>
            <form class="signup-form" method="POST" action="{{ route('Auth.register') }}">
                @csrf
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="sign-up-btn">SIGN UP</button>
            </form>

        </div>
    </div>
</body>
</html>
