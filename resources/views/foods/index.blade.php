@extends('layouts.app')

@section('content')
<style>
/* === Общие стили === */
body {
    background: #000;
    font-family: 'Orbitron', sans-serif;
    color: #d1fae5;
    margin: 0;
    padding: 0;
}

/* === Сайдбар справа === */
.side-menu {
    position: fixed;
    top: 0; right: -280px;
    width: 280px;
    height: 100%;
    background: rgba(15,15,40,0.95);
    box-shadow: -2px 0 20px #22c55e;
    padding: 25px;
    transition: right 0.3s ease;
    z-index: 999;
    border-left: 1px solid #22c55e;
}
.side-menu.active { right: 0; }
.side-menu h3 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #22c55e;
    font-size: 1.4rem;
    text-shadow: 0 0 6px #22c55e;
}
.side-menu ul { list-style: none; padding: 0; margin: 0; }
.side-menu li { margin-bottom: 12px; }
.side-menu a, .side-menu button {
    text-decoration: none;
    color: #22c55e;
    font-weight: 600;
    display: block;
    padding: 10px 14px;
    border-radius: 8px;
    background: rgba(34,197,94,0.05);
    transition: all 0.2s ease;
    border: 1px solid #22c55e;
    cursor: pointer;
    text-shadow: 0 0 4px #22c55e;
}
.side-menu a:hover, .side-menu button:hover { 
    background: rgba(34,197,94,0.2); 
    box-shadow: 0 0 8px #22c55e, 0 0 20px #2dd4bf inset;
}

/* === Кнопка меню === */
.menu-btn {
    position: absolute;
    top: 15px;
    right: 25px;
    background: linear-gradient(45deg,#22c55e,#38bdf8);
    color: #000;
    border: none;
    border-radius: 12px;
    padding: 12px 18px;
    cursor: pointer;
    z-index: 1000;
    font-size: 16px;
    font-weight: 700;
    box-shadow: 0 0 12px #22c55e, 0 4px 12px rgba(34,197,94,0.4);
    transition: all 0.3s ease;
}
.menu-btn:hover { transform: scale(1.05); }

/* === Контейнер профиля === */
.profile-container {
    max-width: 700px;
    margin: 80px auto 50px auto;
    padding: 20px;
}

/* === Карточки профиля === */
.profile-card {
    background: rgba(10,10,30,0.85);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 0 12px #22c55e;
    border-left: 4px solid #22c55e;
    transition: all 0.3s ease;
}
.profile-card h2 {
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 1rem;
    text-shadow: 0 0 6px #22c55e;
}

/* === Поля форм === */
input[type="text"], input[type="email"], input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: 1px solid #22c55e;
    background: rgba(34,197,94,0.05);
    color: #22c55e;
    font-size: 1rem;
}
input:focus { outline:none; border-color:#38bdf8; }

/* === Кнопки === */
button.save-btn, button.delete-btn {
    display: block;
    margin: 10px auto 0;
    padding: 10px 20px;
    font-size: 15px;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 0 12px #22c55e, 0 4px 12px rgba(34,197,94,0.4);
    transition: transform 0.2s;
}
button.save-btn {
    background: linear-gradient(90deg,#22c55e,#3b82f6);
    color: #000;
}
button.save-btn:hover { transform: scale(1.05); }
button.delete-btn {
    background: linear-gradient(90deg,#ef4444,#f87171);
    color: #000;
    box-shadow: 0 0 12px #ef4444, 0 4px 12px rgba(239,68,68,0.4);
}
button.delete-btn:hover { transform: scale(1.05); }

/* === Сообщения === */
.success-msg {
    background: rgba(6,95,70,0.85);
    color: #d1fae5;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
}
</style>

<div class="profile-container">
    <button class="menu-btn" id="menu-toggle">☰ Menu</button>

    <!-- Профиль пользователя -->
    <div class="profile-card">
        <h2>FitLife Profile Information</h2>
        @if(session('status') === 'profile-updated')
            <div class="success-msg">Saved.</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <button type="submit" class="save-btn">Save Profile</button>
        </form>
    </div>

    <!-- Смена пароля -->
    <div class="profile-card">
        <h2>Change Password</h2>
        @if(session('status') === 'password-updated')
            <div class="success-msg">Password Updated.</div>
        @endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')
            <label>Current Password</label>
            <input type="password" name="current_password" required>
            <label>New Password</label>
            <input type="password" name="password" required>
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" required>
            <button type="submit" class="save-btn">Update Password</button>
        </form>
    </div>

    <!-- Удаление аккаунта -->
    <div class="profile-card">
        <h2>Delete Account</h2>
        <p style="text-align:center;">Once you delete your account, this action cannot be undone.</p>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete-btn">Delete Account</button>
        </form>
    </div>
</div>

<!-- Сайдбар -->
<div class="side-menu" id="side-menu">
    <h3>Navigation</h3>
    <ul>
        <li><a href="{{ route('dashboard') }}">Home Page</a></li>
        <li><a href="{{ route('foods.index') }}">Meal Tracker</a></li>
        <li><a href="{{ route('sleep.index') }}">Sleep Tracker</a></li>
        <li><a href="{{ route('water.index') }}">Water Tracker</a></li>
        <li><a href="{{ route('progress.index') }}">Progress Photos</a></li>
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

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            sideMenu.classList.remove('active');
        }
    });
});
</script>
@endsection
