<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitLife Neon</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* === Reset & Base === */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Orbitron', sans-serif;
            background:#000;
            color:#0ff;
            overflow-x:hidden;
        }
        a { text-decoration:none; }

        /* === Neon Animations === */
        @keyframes neon-glow {
            0%, 100% { text-shadow: 0 0 5px #0ff, 0 0 10px #0ff, 0 0 20px #0ff, 0 0 40px #0ff; }
            50% { text-shadow: 0 0 10px #0ff, 0 0 20px #0ff, 0 0 30px #0ff, 0 0 50px #0ff; }
        }
        @keyframes pulse {
            0%,100% { transform: scale(1); opacity:0.7; }
            50% { transform: scale(1.05); opacity:1; }
        }

        /* === Header === */
        header {
            position: fixed;
            top:0; left:0; width:100%;
            background: rgba(0,0,0,0.8);
            display:flex;
            justify-content:flex-end;
            padding:20px 40px;
            z-index:1000;
            border-bottom: 1px solid #0ff;
        }
        header nav a {
            margin-left:20px;
            padding:10px 20px;
            border-radius:8px;
            font-weight:700;
            color:#0ff;
            text-shadow: 0 0 5px #0ff;
            transition: all 0.3s ease;
        }
        header nav a.primary {
            background: linear-gradient(45deg,#ff00ff,#8000ff);
            color:#fff;
            text-shadow:none;
        }
        header nav a:hover { color:#ff0; text-shadow:0 0 10px #ff0,0 0 20px #ff0; }
        header nav a.primary:hover { background:#ff00ff; }

        /* === Hero Section === */
        .hero {
            min-height:100vh;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            background: radial-gradient(circle at top, #0ff 0%, #000 100%);
            padding:0 20px;
        }
        .hero h1 {
            font-size:4rem;
            color:#0ff;
            text-shadow:0 0 10px #0ff, 0 0 20px #38bdf8;
            animation: neon-glow 2s infinite alternate;
        }
        .hero p {
            font-size:1.5rem;
            max-width:700px;
            margin:20px 0 40px;
            color:#0ff;
            text-shadow:0 0 5px #0ff,0 0 10px #38bdf8;
        }
        .hero .cta-btn {
            padding:16px 40px;
            font-size:1.2rem;
            font-weight:700;
            border-radius:12px;
            background: linear-gradient(90deg,#ff00ff,#0ff);
            color:#000;
            box-shadow:0 0 20px #ff00ff,0 0 40px #0ff inset;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        .hero .cta-btn:hover {
            transform: scale(1.05);
            box-shadow:0 0 40px #ff00ff,0 0 60px #0ff inset;
        }

        /* === Features Section === */
        .features {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
            padding:80px 20px;
            max-width:1200px;
            margin:0 auto;
        }
        .feature-card {
            background: rgba(0,0,0,0.8);
            border: 2px solid #0ff;
            border-radius:20px;
            padding:30px;
            text-align:center;
            box-shadow:0 0 20px #0ff inset;
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow:0 0 40px #ff00ff inset;
        }
        .feature-card h3 {
            font-size:1.5rem;
            margin-bottom:15px;
            color:#ff0;
            text-shadow:0 0 10px #ff0,0 0 20px #ff00ff;
        }
        .feature-card p {
            font-size:1rem;
            color:#0ff;
        }

        /* === Footer === */
        footer {
            background:#000;
            color:#0ff;
            padding:60px 20px;
            text-align:center;
            font-family:'Orbitron', sans-serif;
        }
        footer h2 {
            font-size:2rem;
            color:#0ff;
            text-shadow:0 0 10px #0ff,0 0 20px #38bdf8;
            margin-bottom:20px;
        }
        footer p { color:#0ff; margin-bottom:20px; }
        footer a {
            margin:0 15px;
            color:#ff00ff;
            font-weight:700;
            text-shadow:0 0 5px #ff00ff,0 0 10px #ff69b4;
            transition:0.3s;
        }
        footer a:hover { color:#0ff; text-shadow:0 0 10px #0ff,0 0 20px #38bdf8; }

        @media(max-width:768px){
            .hero h1 { font-size:3rem; }
            .hero p { font-size:1.2rem; }
            .features { gap:20px; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        @if(Route::has('login'))
            <nav>
                @auth
                    <a href="{{ url('/dashboard') }}" class="primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="primary">Sign up</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Hero -->
    <section class="hero">
        <h1>Welcome to FitLife</h1>
        <p>Track meals, sleep, hydration, and goals. Glow through your fitness journey with neon vibes!</p>
        @guest
            <a href="{{ route('register') }}" class="cta-btn">Get Started</a>
        @endguest
    </section>

    <!-- Features -->
    <section class="features">
        <div class="feature-card">
            <h3>🥗 Meal Tracker</h3>
            <p>Log and analyze your meals with AI-powered insights.</p>
        </div>
        <div class="feature-card">
            <h3>🛌 Sleep Monitor</h3>
            <p>Track your sleep cycles and improve recovery.</p>
        </div>
        <div class="feature-card">
            <h3>💧 Hydration</h3>
            <p>Stay hydrated by tracking daily water intake.</p>
        </div>
        <div class="feature-card">
            <h3>📊 Dashboard</h3>
            <p>Visualize progress with neon charts and stats.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <h2>FitLife</h2>
        <p>Glow through your fitness journey. All rights reserved &copy; {{ date('Y') }}</p>
        <div>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </footer>

</body>
</html>
