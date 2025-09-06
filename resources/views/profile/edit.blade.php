@extends('layouts.app')

@section('content')
<style>
/* === Общий стиль киберпанк === */
html, body {
    margin: 0;
    padding: 0;
    font-family: 'Orbitron', sans-serif;
    background: #000;
    color: #d1fae5;
    overflow-x: hidden;
}

/* === Сайдбар справа === */
.side-menu {
    position: fixed;
    top: 0;
    right: -280px;
    width: 280px;
    height: 100%;
    background: rgba(15,15,40,0.95);
    box-shadow: -2px 0 20px #22c55e;
    padding: 25px;
    transition: right 0.3s ease;
    z-index: 999;
    border-left: 1px solid #22c55e;
    overflow-y: auto;
}
.side-menu.active { right: 0; }
.side-menu h3 {
    margin-top:0;
    margin-bottom:20px;
    color:#22c55e;
    font-size:1.4rem;
    text-shadow: 0 0 6px #22c55e;
}
.side-menu ul { list-style:none; padding:0; margin:0; }
.side-menu li { margin-bottom:12px; }
.side-menu a, .side-menu button {
    text-decoration:none;
    color:#22c55e;
    font-weight:600;
    display:block;
    padding:10px 14px;
    border-radius:8px;
    background: rgba(34,197,94,0.05);
    border:1px solid #22c55e;
    cursor:pointer;
    text-shadow: 0 0 4px #22c55e;
    transition: all 0.2s ease;
}
.side-menu a:hover, .side-menu button:hover {
    background: rgba(34,197,94,0.2);
    box-shadow: 0 0 8px #22c55e, 0 0 20px #2dd4bf inset;
}

/* === Кнопка меню фиксированная === */
.menu-btn {
    position: fixed;
    top: 10px;
    right: 20px;
    background: linear-gradient(45deg,#22c55e,#38bdf8);
    color: #000;
    border: none;
    border-radius: 12px;
    padding: 12px 18px;
    cursor: pointer;
    z-index: 1100;
    font-size: 16px;
    font-weight: 700;
    box-shadow: 0 0 12px #22c55e, 0 4px 12px rgba(34,197,94,0.4);
    transition: right 0.3s ease, transform 0.2s;
}
.menu-btn:hover { transform: scale(1.05); }

/* === Основной контент === */
.dashboard-main {
    padding: 60px 20px 40px 20px;
    max-width: 600px;
    margin: 0 auto;
    text-align: center;
}

/* === Контентная карточка === */
.content-wrapper {
    background: rgba(15,15,40,0.85);
    border-radius: 20px;
    box-shadow: 0 0 20px #22c55e;
    padding: 40px 25px;
    text-align: center;
}

/* === Заголовок === */
h1 {
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 900;
    color: #22c55e;
    text-shadow: 0 0 6px #22c55e, 0 0 20px #38bdf8;
}
h1 span { color: #38bdf8; }

/* === Поля формы === */
.form-group {
    margin-bottom: 18px;
    text-align: left;
}
label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #a5f3fc;
}
input[type="text"], input[type="email"], input[type="password"], select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid #22c55e;
    font-size: 1rem;
    background: rgba(0,0,0,0.6);
    color: #d1fae5;
    box-shadow: 0 0 8px #22c55e inset;
    transition: border-color 0.2s, box-shadow 0.2s;
}
input:focus, select:focus {
    border-color: #38bdf8;
    outline: none;
    box-shadow: 0 0 12px #38bdf8 inset;
}

/* === Кнопки сохранения === */
button.save-btn, button.delete-btn {
    width: 100%;
    padding: 0.85rem;
    font-size: 1rem;
    font-weight: 700;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    margin-top: 10px;
    box-shadow: 0 0 12px #22c55e;
    transition: transform 0.2s, box-shadow 0.2s;
}
button.save-btn {
    background: linear-gradient(90deg, #22c55e, #3b82f6);
    color: #000;
}
button.save-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #22c55e, 0 0 40px #3b82f6 inset;
}
button.delete-btn {
    background: linear-gradient(90deg, #ef4444, #f87171);
    color: #fff;
}
button.delete-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #ef4444, 0 0 40px #f87171 inset;
}

/* === Сообщения успеха === */
.success-msg {
    background: rgba(34,197,94,0.2);
    color: #22c55e;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 600;
}

/* === Адаптивность === */
@media (max-width: 480px) {
    .dashboard-main { padding: 60px 15px 30px 15px; }
    h1 { font-size: 2rem; }
}
</style>

<!-- Сайдбар -->
<div class="side-menu" id="side-menu">
    <h3>Navigation</h3>
    <ul>
        <li><a href="{{ route('dashboard') }}">Home Page</a></li>
        <li><a href="{{ route('foods.index') }}">Meal Tracker</a></li>
        <li><a href="{{ route('sleep.index') }}">Sleep Tracker</a></li>
        <li><a href="{{ route('water.index') }}">Water Tracker</a></li>
        <li><a href="{{ route('progress.index') }}">Progress Photo</a></li>
        <li><a href="{{ route('goals.index') }}">Goals</a></li>
        <li><a href="{{ route('calories.index') }}">Calorie Calculator</a></li>
        <li><a href="{{ route('biography.edit') }}">Biography</a></li>
        <li><a href="{{ route('profile.edit') }}">Profile</a></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        </li>
    </ul>
</div>

<!-- Контент -->
<div class="dashboard-main">
    <button class="menu-btn" id="menu-toggle">☰ Menu</button>

    <div class="content-wrapper">
        <h1><span>Profile</span> Settings</h1>

        @if(session('status'))
            <div class="success-msg">{{ session('status') }}</div>
        @endif

        <!-- Профиль -->
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <button type="submit" class="save-btn">Save Profile</button>
        </form>

        <!-- Смена пароля -->
        <form action="{{ route('password.update') }}" method="POST" style="margin-top:30px;">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="save-btn">Update Password</button>
        </form>

        <!-- Удаление аккаунта -->
        <form action="{{ route('profile.destroy') }}" method="POST" style="margin-top:30px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete-btn">Delete Account</button>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
        menuBtn.style.right = sideMenu.classList.contains('active') ? '305px' : '20px';
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            sideMenu.classList.remove('active');
            menuBtn.style.right = '20px';
        }
    });
});
</script>
@endsection
