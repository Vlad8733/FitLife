@extends('layouts.app')

@section('content')
<style>
/* === Общие стили: черный фон + киберпанк неон === */
body, html {
    height: 100%;
    margin: 0;
    background: #000;
    font-family: 'Orbitron', sans-serif;
    color: #d1fae5;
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

/* === Кнопка меню (фиксированная) === */
.menu-btn {
    position: fixed;
    top: 20px; /* всегда сверху */
    right: 25px; /* стандартное правое положение */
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

/* === Контент страницы сна === */
.sleep-page {
    padding: 10px 15px 20px;
    transition: margin-right 0.3s ease;
}

/* === Заголовок === */
.sleep-page h1 {
    font-size: 2.75rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
    margin-bottom: 30px;
}
.sleep-page h1 span { color: #38bdf8; }

/* === Успешное уведомление === */
.alert.success {
    background-color: rgba(10,10,30,0.8);
    color: #22c55e;
    padding: 15px 18px;
    margin-bottom: 25px;
    border-radius: 12px;
    border-left: 6px solid #22c55e;
    font-weight: 500;
    box-shadow: 0 0 12px #22c55e;
}

/* === Форма сна === */
.sleep-form {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 35px;
}
.form-group { flex: 1 1 220px; display: flex; flex-direction: column; }
.form-group label { margin-bottom: 8px; font-weight: 600; color: #a5f3fc; }
.form-group input {
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid #22c55e;
    font-size: 1rem;
    background: rgba(0,0,20,0.8);
    color: #d1fae5;
    box-shadow: 0 0 8px #22c55e inset;
}
.form-group input:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 12px #38bdf8;
}
.btn {
    flex-basis: 100%;
    padding: 14px;
    background: linear-gradient(90deg, #22c55e, #3b82f6, #f472b6);
    color: #000;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 0 12px #22c55e, 0 4px 12px rgba(34,197,94,0.4);
    transition: transform 0.2s;
}
.btn:hover { transform: scale(1.05); }

/* === Таблица истории сна === */
.table-wrapper { overflow-x: auto; margin-top: 25px; border-radius: 12px; }
.sleep-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
    background: rgba(0,0,20,0.8);
    border-radius: 12px;
    overflow: hidden;
}
.sleep-table th, .sleep-table td {
    padding: 14px 16px;
    text-align: center;
    font-size: 0.95rem;
}
.sleep-table th {
    background: rgba(34,197,94,0.2);
    color: #22c55e;
    font-weight: 600;
    text-transform: uppercase;
    text-shadow: 0 0 4px #22c55e;
}
.sleep-table td {
    border-top: 1px solid rgba(34,197,94,0.2);
    color: #d1fae5;
}
.sleep-table tbody tr:nth-child(even) { background: rgba(10,10,30,0.6); }

/* === Среднее значение сна === */
.average {
    margin-top: 25px;
    padding: 15px;
    background: rgba(10,10,30,0.8);
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    color: #22c55e;
    border-left: 6px solid #22c55e;
    box-shadow: 0 0 12px #22c55e;
}

/* === Адаптивность === */
@media (max-width: 768px){
    .sleep-page { padding: 60px 15px 30px; }
    .form-group { flex: 1 1 100%; }
}
@media (max-width: 480px){
    .sleep-page h1 { font-size: 2rem; }
    .btn { font-size: 14px; padding: 12px; }
    .sleep-table { font-size: 0.85rem; }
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

<!-- Контент страницы сна -->
<div class="sleep-page" id="sleep-page">
    <h1><span>FitLife</span> Sleep Tracker</h1>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('sleep.store') }}" method="POST" class="sleep-form">
        @csrf
        <div class="form-group">
            <label for="date">Date:</label>
            <input type="date" name="date" required>
        </div>
        <div class="form-group">
            <label for="start_time">Start Time:</label>
            <input type="time" name="start_time" required>
        </div>
        <div class="form-group">
            <label for="end_time">End Time:</label>
            <input type="time" name="end_time" required>
        </div>
        <button type="submit" class="btn">Add Sleep Record</button>
    </form>

    <h2>📊 Sleep History</h2>
    <div class="table-wrapper">
        <table class="sleep-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Duration (h)</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sleeps as $sleep)
                <tr>
                    <td>{{ $sleep->date }}</td>
                    <td>{{ $sleep->start_time }}</td>
                    <td>{{ $sleep->end_time }}</td>
                    <td>{{ round($sleep->duration, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No sleep records yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($average)
        <div class="average">
            Average sleep: <strong>{{ round($average, 2) }} hours</strong>
        </div>
    @endif
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');
    const sleepPage = document.getElementById('sleep-page');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
        if(sideMenu.classList.contains('active')){
            sleepPage.style.marginRight = '280px';
            menuBtn.style.right = '305px'; // сдвиг кнопки при открытом сайдбаре
        } else {
            sleepPage.style.marginRight = '0';
            menuBtn.style.right = '25px';
        }
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            sideMenu.classList.remove('active');
            sleepPage.style.marginRight = '0';
            menuBtn.style.right = '25px';
        }
    });
});
</script>
@endsection
