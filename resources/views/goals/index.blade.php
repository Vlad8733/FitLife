@extends('layouts.app')

@section('content')
<style>
/* === Общий стиль киберпанк === */
html, body {
    margin: 0;
    padding: 0;
    background: #000;
    font-family: 'Orbitron', sans-serif;
    color: #d1fae5;
    overflow-x: hidden;
}

/* === Контейнер дашборда === */
.dashboard-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 30px 20px;
    position: relative; /* важно для absolute кнопки меню */
}

/* === Заголовок === */
.dashboard-header {
    text-align: center;
    margin-bottom: 2.5rem;
}
.dashboard-header h1 {
    font-size: 2.75rem;
    font-weight: 900;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
}
.dashboard-header h1 span { color: #38bdf8; }
.dashboard-header p { color: #a5f3fc; font-size: 1rem; margin-top: 0.5rem; }

/* === Карточки целей === */
.goal-card {
    background: rgba(15,15,40,0.85);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 12px #22c55e;
    transition: transform 0.2s, box-shadow 0.2s;
}
.goal-card:hover {
    transform: scale(1.02);
    box-shadow: 0 0 20px #22c55e, 0 0 40px #38bdf8 inset;
}
.goal-card h3 { color: #22c55e; margin-bottom: 10px; }
.goal-card p { color: #a5f3fc; margin: 5px 0; }

.progress-bar {
    background: rgba(34,197,94,0.2);
    height: 12px;
    border-radius: 12px;
    overflow: hidden;
    margin: 10px 0 15px;
}
.progress {
    background: linear-gradient(90deg, #22c55e, #3b82f6);
    height: 100%;
    transition: width 1s;
    box-shadow: 0 0 8px #22c55e;
}

/* === Кнопки === */
.btn-create, .btn-log {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 16px;
    font-weight: 600;
    color: #000;
    border-radius: 12px;
    text-transform: uppercase;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-create {
    background: linear-gradient(90deg, #22c55e, #3b82f6);
    box-shadow: 0 0 12px #22c55e;
    margin-bottom: 30px; /* Отделяем от карточек */
}
.btn-create:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #22c55e, 0 0 40px #3b82f6 inset;
}
.btn-log {
    background: linear-gradient(90deg, #10b981, #06b6d4);
    box-shadow: 0 0 12px #06b6d4;
}
.btn-log:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #10b981, 0 0 40px #06b6d4 inset;
}

/* === Сайдбар === */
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
}
.side-menu.active { right: 0; }
.side-menu h3 { margin-top: 0; margin-bottom: 20px; color: #22c55e; font-size: 1.4rem; text-shadow: 0 0 6px #22c55e; }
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

/* === Кнопка меню, фиксированная в начале === */
.menu-btn {
    position: absolute; /* теперь не следует за скроллом */
    top: 45px;
    right: 25px;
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
    transition: right 0.3s ease, transform 0.3s ease;
}
.menu-btn:hover { transform: scale(1.05); }

/* === Адаптивность === */
@media (max-width: 768px){
    .goal-card { font-size: 0.9rem; padding: 16px; }
}
</style>

<!-- Кнопка меню -->
<button class="menu-btn" id="menu-toggle">☰ Menu</button>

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

<!-- Контент дашборда -->
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1><span>FitLife</span> Goals</h1>
        <p>Track your daily progress and stay motivated!</p>
    </div>

    <a href="{{ route('goals.create') }}" class="btn-create">+ Create New Goal</a>

    @foreach($goals as $goal)
        <div class="goal-card">
            <h3>{{ ucfirst($goal->type) }} Goal</h3>
            <p><strong>Target:</strong> {{ $goal->target_value }}</p>
            <p><strong>Current:</strong> {{ $goal->current_value }}</p>
            <p><strong>End Date:</strong> {{ $goal->end_date }}</p>
            @if($goal->description)
                <p><em>{{ $goal->description }}</em></p>
            @endif

            <div class="progress-bar">
                <div class="progress" style="width: {{ min($goal->current_value / $goal->target_value * 100, 100) }}%;"></div>
            </div>

            <a href="{{ route('goals.log', $goal) }}" class="btn-log">+ Log Progress</a>
        </div>
    @endforeach
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
        // Смещаем кнопку вместе с сайдбаром
        if(sideMenu.classList.contains('active')){
            menuBtn.style.right = '305px';
        } else {
            menuBtn.style.right = '25px';
        }
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target) && sideMenu.classList.contains('active')) {
            sideMenu.classList.remove('active');
            menuBtn.style.right = '25px';
        }
    });
});
</script>
@endsection
