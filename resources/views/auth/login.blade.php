<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }
        .login-wrapper {
            position: relative;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        .circle {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
        }
        .circle.purple {
            top: -150px;
            left: -150px;
            background: rgba(128, 0, 255, 0.4);
            animation: spin 20s linear infinite;
        }
        .circle.pink {
            bottom: -150px;
            right: -150px;
            background: rgba(255, 0, 128, 0.4);
            animation: pulse 6s ease-in-out infinite;
        }
        .login-card {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(64, 0, 128, 0.8), rgba(32, 0, 64, 0.8), rgba(255, 0, 128, 0.5));
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 40px rgba(255, 0, 255, 0.4);
            border: 1px solid rgba(255, 105, 180, 0.3);
            text-align: center;
        }
        .login-card .logo {
            width: 90px;
            margin-bottom: 20px;
        }
        .login-card h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 0 0 10px rgba(255, 0, 255, 0.6);
        }
        .login-card .subtitle {
            font-size: 16px;
            color: #ccc;
            margin-bottom: 20px;
        }
        .login-card .subtitle span {
            color: #ff69b4;
            font-weight: 600;
        }
        .login-card label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #ddd;
        }
        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: none;
            margin-bottom: 15px;
            background: rgba(0, 0, 0, 0.4);
            color: #fff;
            font-size: 14px;
            box-shadow: 0 0 10px rgba(255, 0, 128, 0.3) inset;
        }
        .login-card input:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(236, 72, 153, 0.8);
        }
        .remember {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .remember input {
            margin-right: 8px;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer a {
            color: #ccc;
            font-size: 13px;
            text-decoration: underline;
            transition: color 0.2s;
        }
        .footer a:hover {
            color: #ff69b4;
        }
        .btn {
            background: linear-gradient(90deg, #ff69b4, #8000ff);
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(236, 72, 153, 0.8);
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #aaa;
            font-size: 14px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .divider span {
            padding: 0 10px;
        }
        .social {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .social button {
            padding: 12px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            color: #fff;
            font-weight: 600;
            background: rgba(0, 0, 0, 0.4);
            transition: background 0.3s;
        }
        .social button.facebook:hover {
            background: rgba(59, 89, 152, 0.6);
        }
        .social button.google:hover {
            background: rgba(219, 68, 55, 0.6);
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="circle purple"></div>
        <div class="circle pink"></div>

        <div class="login-card">
            <img src="{{ asset('storage/logo/logoFitLife.jpg') }}" alt="FitLife Logo" class="logo">

            <h2>Welcome Back ⚡</h2>
            <p class="subtitle">Log in to your <span>FitLife account</span></p>

            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="you@example.com" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="••••••••" required>

                <div class="remember">
                    <input type="checkbox" id="remember_me" name="remember">
                    <label for="remember_me">Remember me</label>
                </div>

                <div class="footer">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    @endif
                    <button type="submit" class="btn">Log in</button>
                </div>
            </form>

            <div class="divider"><span>or</span></div>

            <div class="social">
                <button class="facebook">Facebook</button>
                <button class="google">Google</button>
            </div>
        </div>
    </div>
</body>
</html>
