@extends('layouts.app')

@section('content')
<style>
/* === Общий стиль: черный фон + киберпанк неон === */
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
    margin: 0 auto;
    padding: 50px 20px 40px;
}

/* === Заголовок === */
.dashboard-header {
    text-align: center;
    margin-bottom: 2.5rem;
}
.dashboard-header h1 {
    font-size: 2.75rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
}
.dashboard-header h1 span { color: #38bdf8; }
.dashboard-header p { color: #a5f3fc; font-size: 1rem; margin-top: 0.5rem; }

/* === KPI-блоки === */
.kpi-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 3rem;
}
.kpi-card {
    background: rgba(15,15,40,0.8);
    border-radius: 12px;
    padding: 1.25rem 1.5rem;
    flex: 1 1 220px;
    text-align: center;
    box-shadow: 0 0 12px #22c55e;
}
.kpi-card h3 { font-size: 1.1rem; color: #a5f3fc; margin-bottom: 0.25rem; }
.kpi-card p { font-size: 1.25rem; color: #22c55e; font-weight: 700; }

/* === Форма логирования === */
.form-logging {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
    gap: 0.5rem;
}
.form-logging input {
    padding: 0.5rem;
    border: 1px solid #22c55e;
    border-radius: 8px;
    flex: 1;
    background: rgba(0,0,20,0.8);
    color: #d1fae5;
    box-shadow: 0 0 8px #22c55e inset;
}
.form-logging input:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 12px #38bdf8;
}
.form-logging button {
    padding: 0.5rem 1rem;
    background: linear-gradient(45deg, #22c55e, #3b82f6);
    color: #000;
    font-weight: 600;
    border-radius: 8px;
    box-shadow: 0 0 12px #22c55e;
    cursor: pointer;
}
.form-logging button:hover { transform: scale(1.05); }

/* === История === */
.history-section h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    text-align: center;
    font-weight: 700;
    color: #22c55e;
    text-shadow: 0 0 6px #22c55e;
}
.table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
    background: rgba(0,0,20,0.8);
    border-radius: 12px;
    overflow: hidden;
}
th, td { padding: 14px 16px; text-align: center; font-size: 0.95rem; }
th {
    background: rgba(34,197,94,0.2);
    color: #22c55e;
    font-weight: 600;
    text-transform: uppercase;
    text-shadow: 0 0 4px #22c55e;
}
td { border-top: 1px solid rgba(34,197,94,0.2); color: #d1fae5; }
.table-wrapper tbody tr:nth-child(even) { background: rgba(10,10,30,0.6); }
.no-logs { text-align: center; color: #a5f3fc; padding: 2rem 0; }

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

/* === Кнопка меню фиксированная === */
.menu-btn {
    position: fixed;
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
    transition: all 0.3s ease;
}
.menu-btn:hover { transform: scale(1.05); }

/* === Адаптивность === */
@media (max-width: 768px){
    .kpi-container { flex-direction: column; align-items: center; }
    table { font-size: 0.85rem; }
    .dashboard-container { padding: 30px 15px 20px; }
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
<div class="dashboard-container" id="dashboard-container">
    <div class="dashboard-header">
        <h1><span>Water</span> Tracker</h1>
        <p>Log your daily water intake and stay hydrated!</p>
    </div>

    <div class="kpi-container">
        <div class="kpi-card">
            <h3>Total Water Today (ml)</h3>
            <p>{{ $logs->sum('amount') ?? 0 }}</p>
        </div>
    </div>

    <form action="{{ route('water.store') }}" method="POST" class="form-logging">
        @csrf
        <input type="number" name="amount" placeholder="Amount (ml)" required>
        <button type="submit">Log Water</button>
    </form>

    <div class="history-section">
        <h2>History</h2>
        @if($logs->isEmpty())
            <div class="no-logs">No water logs yet.</div>
        @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Amount (ml)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    function toggleMenu() {
        sideMenu.classList.toggle('active');
        // кнопка смещаем, чтобы не перекрывала меню
        if(sideMenu.classList.contains('active')){
            menuBtn.style.right = '305px';
        } else {
            menuBtn.style.right = '25px';
        }
    }

    menuBtn.addEventListener('click', toggleMenu);

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target) && sideMenu.classList.contains('active')) {
            sideMenu.classList.remove('active');
            menuBtn.style.right = '25px';
        }
    });
});
</script>
@endsection
