<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Register</title>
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
        .register-wrapper {
            position: relative;
            width: 100%;
            max-width: 450px;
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
        .register-card {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(64, 0, 128, 0.85), rgba(32, 0, 64, 0.85), rgba(255, 0, 128, 0.5));
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 40px rgba(255, 0, 255, 0.4);
            border: 1px solid rgba(255, 105, 180, 0.3);
            text-align: center;
        }
        .register-card .logo {
            width: 90px;
            margin-bottom: 20px;
        }
        .register-card h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 0 0 10px rgba(255, 0, 255, 0.6);
        }
        .register-card .subtitle {
            font-size: 16px;
            color: #ccc;
            margin-bottom: 20px;
        }
        .register-card .subtitle span {
            color: #ff69b4;
            font-weight: 600;
        }
        .register-card label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-size: 14px;
            color: #ddd;
        }
        .register-card input[type="text"],
        .register-card input[type="email"],
        .register-card input[type="password"] {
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
        .register-card input:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(236, 72, 153, 0.8);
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
    <div class="register-wrapper">
        <div class="circle purple"></div>
        <div class="circle pink"></div>

        <div class="register-card">
            <img src="{{ asset('storage/logo/logoFitLife.jpg') }}" alt="FitLife Logo" class="logo">

            <h2>Create Your Account ✨</h2>
            <p class="subtitle">Join <span>FitLife</span> and start your journey</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">

                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

                <div class="footer">
                    <a href="{{ route('login') }}">Already registered?</a>
                    <button type="submit" class="btn">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
