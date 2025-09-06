@extends('layouts.app')

@section('content')
<style>
/* === Общий стиль: черный фон + киберпанк неон === */
html, body {
    height: 100%;
    margin: 0;
    background: #000;
    font-family: 'Orbitron', sans-serif;
    color: #d1fae5;
    overflow-x: hidden;
}

/* === Контейнер контента === */
.content-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 20px 40px;
}

/* === Заголовок === */
.progress-header {
    text-align: left;
    padding-bottom: 20px;
}
.progress-header h1 {
    font-size: 2.75rem;
    font-weight: 900;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
}
.progress-header h1 span { color: #38bdf8; }
.progress-header p { color: #a5f3fc; font-size: 1.125rem; margin-top: 0.5rem; }

/* === Сетка карточек === */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
}

/* === Карточки === */
.card {
    background: rgba(15,15,40,0.8);
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 0 12px #22c55e;
}
.card:hover { transform: scale(1.02); box-shadow: 0 0 20px #22c55e, 0 0 40px #38bdf8; }

/* Фото карточки */
.card img {
    display: block;
    width: auto;
    max-width: 100%;
    height: auto;
    border-radius: 6px;
}

/* Контент карточки */
.card-content {
    padding: 8px 10px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
}
.card-content p, .card-date {
    font-size: 0.95rem;
    color: #a5f3fc;
}

/* === Кнопки === */
.button {
    padding: 8px 12px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    width: 100%;
    transition: transform 0.2s, box-shadow 0.2s;
    margin-top: 5px;
    color: #000;
}
.button:hover { transform: scale(1.05); }

.button-add { background: linear-gradient(90deg, #22c55e, #3b82f6); box-shadow: 0 0 8px #22c55e, 0 0 16px #3b82f6; }
.button-update { background: linear-gradient(90deg, #10b981, #06b6d4); box-shadow: 0 0 8px #10b981, 0 0 16px #06b6d4; }
.button-delete { background: linear-gradient(90deg, #ef4444, #f87171); box-shadow: 0 0 8px #ef4444, 0 0 16px #f87171; }

/* === Формы === */
input[type="text"], input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid #22c55e;
    margin-bottom: 10px;
    font-size: 1rem;
    background: rgba(0,0,20,0.8);
    color: #d1fae5;
    box-shadow: 0 0 8px #22c55e inset;
}
input[type="text"]:focus, input[type="file"]:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 12px #38bdf8;
}
form { display: flex; flex-direction: column; gap: 8px; }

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

/* === Кнопка меню === */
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
@media (max-width: 600px) {
    h1 { font-size: 2rem; }
    .button { font-size: 0.85rem; padding: 8px 12px; }
    .grid { grid-template-columns: 1fr; }
    .card img { width: 100%; height: auto; }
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

<div class="content-container">
    <div class="progress-header">
        <h1><span>FitLife</span> Progress Photos</h1>
        <p>Track your transformation and stay motivated!</p>
    </div>

    <!-- Add Progress Photo -->
    <div class="card" style="padding: 1rem; margin-bottom: 1.5rem;">
        <h2 style="margin-bottom: 0.5rem; text-align:center; color:#22c55e;">➕ Add New Photo</h2>
        <form action="{{ route('progress.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="photo" required>
            <input type="text" name="description" placeholder="Description">
            <button type="submit" class="button button-add">Add Photo</button>
        </form>
    </div>

    <!-- List Progress Photos -->
    <div class="grid">
        @foreach($progressPhotos as $progress)
        <div class="card">
            <img src="{{ asset('storage/' . $progress->photo) }}" alt="Progress Photo">
            <div class="card-content">
                <p>{{ $progress->description ?? 'No description' }}</p>
                <div class="card-date">
                    Uploaded: {{ $progress->created_at->format('M d, Y H:i') }}
                </div>

                <form action="{{ route('progress.update', $progress->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="description" value="{{ $progress->description }}">
                    <button type="submit" class="button button-update">Update</button>
                </form>

                <form action="{{ route('progress.destroy', $progress->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button-delete">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target) && sideMenu.classList.contains('active')) {
            sideMenu.classList.remove('active');
        }
    });
});
</script>
@endsection
