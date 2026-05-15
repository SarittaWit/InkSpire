<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InkSpire</title>
    <link rel="stylesheet" href="{{asset('css/sign_in.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="signin-panel">
            <h2>Sign in to InkSpire</h2>
            <div class="social-login">
                <button class="social-btn"><i class="fab fa-facebook-f"></i></button>
                <button class="social-btn"><i class="fab fa-google-plus-g"></i></button>
                <button class="social-btn"><i class="fab fa-linkedin-in"></i></button>
            </div>
            <p class="or-text">or use your email account:</p>
            <form class="signin-form" method="POST" action="{{ route('Auth.login') }}">
                @csrf
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="text" name="login" placeholder="Email or Username" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="sign-in-btn">SIGN IN</button>
            </form>

        </div>
        <div class="hello-friend-panel">
            <h1>Hello, Friend!</h1>
            <p>Enter your personal details and start journey with us</p>
            <button class="sign-up-btn"><a href="{{route('Auth.register')}}" style="text-decoration: none">SIGN UP</a></button>
        </div>
    </div>
</body>
</html>
