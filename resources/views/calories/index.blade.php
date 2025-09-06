@extends('layouts.app')

@section('content')
<style>
/* === Общий стиль киберпанк === */
html, body {
    margin: 0;
    padding: 0;
    font-family: 'Orbitron', sans-serif;
    background: #000000;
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
    position: absolute;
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

/* === Основной контент центрированный === */
.content-wrapper {
    padding: 60px 20px 40px 20px;
    margin: 0 auto;
    max-width: 800px;
    text-align: center;
}

/* === Калькулятор === */
.calculator h1 {
    font-size: 2rem;
    color: #22c55e;
    margin-bottom: 20px;
    text-shadow: 0 0 6px #22c55e, 0 0 20px #38bdf8;
}

.calculator form {
    display:flex;
    flex-direction:column;
    gap:15px;
    background: rgba(15,15,40,0.85);
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 0 12px #22c55e;
}

.calculator input, .calculator select {
    padding:12px;
    border-radius:12px;
    border:1px solid #22c55e;
    background: rgba(0,0,0,0.6);
    color:#d1fae5;
    font-size:1rem;
}

.calculator input:focus, .calculator select:focus {
    outline:none;
    border-color:#38bdf8;
    box-shadow:0 0 8px #38bdf8;
}

/* === Кнопка Calculate === */
.calculator button {
    padding:12px;
    background: linear-gradient(90deg,#22c55e,#3b82f6);
    color:#000;
    border:none;
    border-radius:12px;
    font-weight:700;
    cursor:pointer;
    text-transform: uppercase;
    box-shadow: 0 0 12px #22c55e;
    transition: transform 0.2s, box-shadow 0.2s;
}
.calculator button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #22c55e, 0 0 40px #3b82f6 inset;
}

/* === Результаты калькулятора === */
.result {
    margin-top:30px;
    background: rgba(15,15,40,0.85);
    padding:20px;
    border-radius:20px;
    border-left:6px solid #22c55e;
    box-shadow: 0 0 12px #22c55e;
    text-align:left;
}
.result h2, .result p {
    color:#d1fae5;
}

/* Адаптивность */
@media(max-width:768px) {
    .menu-btn { top:10px; right:10px; font-size:14px; padding:10px 14px; }
    .side-menu { width: 80%; right: -80%; }
    .side-menu.active { right: 0; }
    .content-wrapper { margin: 0 auto; padding: 20px; max-width: 100%; }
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
<div class="content-wrapper">
    <!-- Кнопка меню -->
    <button class="menu-btn" id="menu-toggle">☰ Menu</button>

    <div class="calculator">
        <h1>Calorie & Macro Calculator</h1>

        <form action="{{ route('calories.calculate') }}" method="POST">
            @csrf
            <input type="number" name="weight" placeholder="Weight (kg)" value="{{ old('weight', $user->weight) }}" required>
            <input type="number" name="height" placeholder="Height (cm)" value="{{ old('height', $user->height) }}" required>
            <input type="number" name="age" placeholder="Age" value="{{ old('age', $user->age) }}" required>
            <select name="activity_level" required>
                <option value="">Select Activity Level</option>
                <option value="sedentary" {{ old('activity_level', $user->activity_level)=='sedentary'?'selected':'' }}>Sedentary</option>
                <option value="light" {{ old('activity_level', $user->activity_level)=='light'?'selected':'' }}>Light</option>
                <option value="moderate" {{ old('activity_level', $user->activity_level)=='moderate'?'selected':'' }}>Moderate</option>
                <option value="active" {{ old('activity_level', $user->activity_level)=='active'?'selected':'' }}>Active</option>
            </select>
            <select name="goal_type" required>
                <option value="">Select Goal</option>
                <option value="lose_weight" {{ old('goal_type', $user->goal_type)=='lose_weight'?'selected':'' }}>Lose Weight</option>
                <option value="maintain" {{ old('goal_type', $user->goal_type)=='maintain'?'selected':'' }}>Maintain</option>
                <option value="gain_weight" {{ old('goal_type', $user->goal_type)=='gain_weight'?'selected':'' }}>Gain Weight</option>
            </select>
            <button type="submit">Calculate</button>
        </form>

        @isset($calories)
        <div class="result">
            <h2>Recommended Daily Calories: <strong>{{ round($calories) }} kcal</strong></h2>
            <p>Protein: <strong>{{ $protein }}g</strong></p>
            <p>Fats: <strong>{{ $fat }}g</strong></p>
            <p>Carbs: <strong>{{ $carbs }}g</strong></p>
            <p>Calories consumed today: <strong>{{ $todayCalories }}</strong> kcal</p>
            <p style="color:#065f46; font-weight:600;">
                @if($todayCalories < $calories)
                    You can still eat ~{{ round($calories - $todayCalories) }} kcal today.
                @elseif($todayCalories > $calories)
                    You have exceeded your recommended calories by ~{{ round($todayCalories - $calories) }} kcal.
                @else
                    Perfect! You met your target today.
                @endif
            </p>
        </div>
        @endisset
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');

        if(sideMenu.classList.contains('active')){
            menuBtn.style.right = '305px';
        } else {
            menuBtn.style.right = '20px';
        }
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
