@extends('layouts.app')

@section('content')
<style>
/* === Общие стили: черный фон + киберпанк неон === */
body {
    background: #000000; /* основной черный фон */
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

/* === Основной контент === */
.dashboard-main { padding: 25px; transition: margin-right 0.3s ease; background: #000; }

/* === Заголовок === */
.dashboard-header { text-align: center; margin-bottom: 2.5rem; }
.dashboard-header h1 {
    font-size: 2.75rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
    letter-spacing: -0.5px;
}
.dashboard-header h1 span { color: #38bdf8; }
.dashboard-header p { color: #a5f3fc; font-size: 1rem; margin-top: 0.5rem; text-shadow: 0 0 6px #22c55e; }

/* === Мотивация === */
.motivation {
    text-align: center;
    font-size: 1.2rem;
    font-weight: 600;
    color: #22c55e;
    margin-bottom: 2.5rem;
    font-style: italic;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 1s ease;
    text-shadow: 0 0 6px #22c55e, 0 0 10px #38bdf8;
}

/* === KPI Cards === */
.kpi-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1.75rem;
    margin-bottom: 2.5rem;
    margin-top: 2.5rem; /* <-- добавляем сверху */
}
.kpi-card {
    background: rgba(10,10,30,0.8);
    border-radius: 16px;
    padding: 1.5rem 2rem;
    flex: 1 1 220px;
    box-shadow: 0 0 12px #22c55e;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.kpi-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 0 20px #22c55e, 0 0 30px #38bdf8 inset;
}
.kpi-card h3 { font-size: 1.2rem; color: #a5f3fc; margin-bottom: 0.4rem; text-shadow: 0 0 6px #22c55e; }
.kpi-card p { font-size: 1.5rem; color: #22c55e; font-weight: 700; text-shadow: 0 0 8px #22c55e; }

/* === Истории === */
.history-section {
    background: rgba(10,10,30,0.85);
    border-radius: 16px;
    padding: 1.5rem 2rem;
    margin-bottom: 2.5rem;
    box-shadow: 0 0 12px #22c55e, 0 0 20px #38bdf8 inset;
    border-left: 6px solid #22c55e;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.history-section:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 20px #22c55e, 0 0 30px #38bdf8 inset;
}
.history-section h2 {
    font-size: 1.5rem;
    color: #22c55e;
    text-shadow: 0 0 6px #22c55e, 0 0 10px #38bdf8;
}
.table-wrapper { overflow-x:auto; border-radius:12px; margin-top:1rem; }
.table-wrapper table { width:100%; border-collapse:collapse; background:rgba(0,0,20,0.8); }
.table-wrapper th, .table-wrapper td { padding:12px 14px; font-size:0.95rem; color:#d1fae5; border-bottom:1px solid rgba(34,197,94,0.2); }
.table-wrapper th { background: rgba(34,197,94,0.2); color:#22c55e; text-transform:uppercase; text-shadow:0 0 4px #22c55e; }

/* === Пагинация === */
.pagination { display:flex; justify-content:center; align-items:center; gap:0.25rem; margin:1rem 0; list-style:none; flex-wrap:wrap; }
.pagination li a, .pagination li span { display:inline-block; padding:0.45rem 0.7rem; border-radius:6px; text-decoration:none; color:#d1fae5; border:1px solid #22c55e; font-size:0.9rem; background: rgba(0,0,0,0.3); }
.pagination li.active span { background:#22c55e; color:#000; border-color:#22c55e; }
.pagination li.disabled span { opacity:0.5; cursor:not-allowed; }

/* === Фото-прогресс === */
.photos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 3rem; }
.photo-card {
    background: rgba(10,10,30,0.8);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 0 12px #22c55e;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.photo-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 0 20px #22c55e, 0 0 30px #38bdf8 inset;
}
.photo-card img { width: 100%; height: 140px; object-fit: cover; cursor:pointer; border-bottom:1px solid #22c55e; }
.photo-description { padding:0.75rem 1rem; font-size:0.95rem; background: rgba(34,197,94,0.05); text-align:center; color:#22c55e; font-weight:500; text-shadow:0 0 4px #22c55e; }
.photo-date { text-align:center; font-size:0.8rem; padding:0.5rem 0 0.75rem 0; color:#38bdf8; }

/* === Биография === */
.biography-card {
    background: rgba(0,0,30,0.8);
    padding: 1.75rem;
    border-radius: 16px;
    box-shadow: 0 0 12px #22c55e;
    margin-top: 60px;
}
.biography-card h3 { font-size: 1.3rem; margin-bottom: 1rem; color: #22c55e; text-shadow:0 0 6px #22c55e; }
.biography-card p { margin-bottom: 0.5rem; font-size: 0.95rem; }

/* === Цели === */
.goal-card {
    background: rgba(0,0,30,0.8);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 0 12px #22c55e;
    border-left: 6px solid #22c55e;
}
.progress-bar { background: rgba(255,255,255,0.1); border-radius: 24px; overflow: hidden; height: 16px; margin:0.75rem 0; }
.progress-bar-inner { height:100%; background: linear-gradient(90deg,#22c55e,#38bdf8,#f472b6); width:0; transition: width 2s ease-in-out; border-radius:24px; }

/* === Lightbox === */
#lightbox { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:2000; }
#lightbox-content { position:relative; display:flex; background: rgba(10,10,30,0.95); border-radius:12px; max-width:90%; max-height:90%; overflow:hidden; box-shadow:0 0 20px #22c55e; }
#lightbox-img { max-width:60vw; max-height:80vh; object-fit:contain; transform:scale(0.8); transition:transform 0.3s ease; }
#lightbox-info { padding:20px; max-width:30vw; display:flex; flex-direction:column; justify-content:center; }
#lightbox-info p { margin:5px 0; color:#22c55e; text-shadow:0 0 6px #22c55e; }

/* === Адаптивность === */
@media(max-width: 768px){
    .photos-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
    .photo-card img { height: 120px; }
    .kpi-container { flex-direction: column; gap: 1rem; }
    #lightbox-content { flex-direction: column; max-width: 95%; max-height: 90%; }
    #lightbox-img { max-width: 100%; max-height: 60vh; }
    #lightbox-info { max-width: 100%; padding: 15px; text-align: center; }
}
@media(max-width: 480px){
    .photos-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
    .photo-card img { height: 100px; }
    .dashboard-header h1 { font-size: 1.75rem; }
    .dashboard-header p { font-size: 0.9rem; }
}
</style>

<div class="dashboard-main" id="dashboard-main">
    <button class="menu-btn" id="menu-toggle">☰ Menu</button>

    <div class="dashboard-header">
        <h1><span>Welcome to</span> FitLife</h1>
        <p>Push harder. Track better. Stay stronger!</p>
    </div>

    <div class="motivation" id="motivation"></div>

        <!-- Биография -->
    <div class="biography-card">
        <h3>Your Biography</h3>
        @php $bio = Auth::user()->biography; @endphp
        <p><strong>Name:</strong> {{ $bio->full_name ?? Auth::user()->name }}</p>
        <p><strong>Age:</strong> {{ $bio->age ?? 'Not set' }}</p>
        <p><strong>Height:</strong> {{ $bio->height ?? 'Not set' }} cm</p>
        <p><strong>Weight:</strong> {{ $bio->weight ?? 'Not set' }} kg</p>
        <p><strong>Gender:</strong> {{ ucfirst($bio->gender ?? 'Not set') }}</p>
    </div>

    <div class="kpi-container">
        <div class="kpi-card"><h3>Total Calories</h3><p>{{ $totalCalories ?? 0 }}</p></div>
        <div class="kpi-card"><h3>Total Sleep (h)</h3><p>{{ $totalSleep ?? 0 }}</p></div>
        <div class="kpi-card"><h3>Total Water (ml)</h3><p>{{ $totalWater ?? 0 }}</p></div>
    </div>

    <!-- Истории -->
    <div class="history-section">
        <h2>📊 Meal History</h2>
        <div id="meal-history-wrapper">@include('profile.partials.meal_table')</div>
    </div>
    <div class="history-section">
        <h2>🛌 Sleep History</h2>
        <div id="sleep-history-wrapper">@include('profile.partials.sleep_table')</div>
    </div>
    <div class="history-section">
        <h2>💧 Water History</h2>
        <div id="water-history-wrapper">@include('profile.partials.water_table')</div>
    </div>

    <!-- Фото -->
    <div class="photos-grid">
        @forelse($photos as $photo)
            <div class="photo-card">
                <img src="{{ asset('storage/'.$photo->photo) }}" alt="Progress Photo">
                @if($photo->description)
                    <div class="photo-description">{{ $photo->description }}</div>
                @endif
                <div class="photo-date">Uploaded: {{ $photo->created_at->format('M d, Y H:i') }}</div>
            </div>
        @empty
            <p style="text-align:center;margin:2rem 0;color:#38bdf8;">No progress photos yet.</p>
        @endforelse
    </div>

    <!-- Цели -->
    <div class="history-section">
        <h2>🎯 Your Goals</h2>
        @if($goals->isEmpty())
            <p style="text-align:center;color:#38bdf8;">No goals yet.</p>
        @else
            @foreach($goals as $goal)
                <div class="goal-card">
                    <h3>{{ ucfirst($goal->type) }} Goal (Deadline: {{ $goal->deadline }})</h3>
                    <div class="progress-bar">
                        <div class="progress-bar-inner" style="width: {{ $goal->progressPercent() }}%;"></div>
                    </div>
                    <small>{{ round($goal->current_value,1) }} / {{ $goal->target_value }}</small>
                </div>
            @endforeach
        @endif
    </div>

</div>

<!-- Lightbox -->
<div id="lightbox">
    <div id="lightbox-content">
        <img id="lightbox-img" src="" alt="">
        <div id="lightbox-info">
            <p id="lightbox-date"></p>
            <p id="lightbox-desc"></p>
        </div>
    </div>
</div>

<!-- Sidebar -->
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    const menuBtn = document.getElementById('menu-toggle');
    const sideMenu = document.getElementById('side-menu');
    const dashboardMain = document.getElementById('dashboard-main');

    menuBtn.addEventListener('click', () => {
        sideMenu.classList.toggle('active');
        dashboardMain.style.marginRight = sideMenu.classList.contains('active') ? '280px' : '0';
        menuBtn.style.right = sideMenu.classList.contains('active') ? '300px' : '25px';
    });

    document.addEventListener('click', (e) => {
        if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            sideMenu.classList.remove('active');
            dashboardMain.style.marginRight = '0';
            menuBtn.style.right = '25px';
        }
    });

    // Мотивация
    const quotes = [
        "Every step counts! 💪",
        "Consistency is key.",
        "Stronger every day!",
        "Push yourself, because no one else will.",
        "Small progress is still progress."
    ];
    const motivationEl = document.getElementById('motivation');
    motivationEl.textContent = quotes[Math.floor(Math.random()*quotes.length)];
    setTimeout(()=>{motivationEl.style.opacity=1; motivationEl.style.transform='translateY(0)';},200);

    // Прогресс-бары
    document.querySelectorAll('.progress-bar-inner').forEach(bar=>{
        const width = bar.style.width;
        bar.style.width='0';
        setTimeout(()=>bar.style.width=width,300);
    });

    // AJAX пагинация
    function ajaxPagination(wrapperId){
        const wrapper=document.getElementById(wrapperId);
        wrapper.addEventListener('click',function(e){
            const target=e.target;
            if(target.tagName==='A' && target.closest('.pagination')){
                e.preventDefault();
                const url=target.getAttribute('href');
                if(!url) return;
                fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest'}})
                .then(res=>res.text())
                .then(html=>{
                    const parser=new DOMParser();
                    const doc=parser.parseFromString(html,'text/html');
                    wrapper.innerHTML=doc.querySelector('#'+wrapperId).innerHTML;
                })
                .catch(err=>console.error(err));
            }
        });
    }
    ajaxPagination('meal-history-wrapper');
    ajaxPagination('sleep-history-wrapper');
    ajaxPagination('water-history-wrapper');

    // Lightbox
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxDate = document.getElementById('lightbox-date');
    const lightboxDesc = document.getElementById('lightbox-desc');
    const lightboxContent = document.getElementById('lightbox-content');

    document.querySelectorAll('.photo-card img').forEach(img=>{
        img.addEventListener('click', ()=>{
            lightbox.style.display='flex';
            lightboxImg.src = img.src;
            lightboxImg.style.transform='scale(1)';
            const card = img.closest('.photo-card');
            lightboxDate.textContent = card.querySelector('.photo-date')?.textContent || '';
            lightboxDesc.textContent = card.querySelector('.photo-description')?.textContent || '';
        });
    });

    lightbox.addEventListener('click', (e)=>{
        if(e.target===lightbox || e.target===lightboxContent){
            lightbox.style.display='none';
            lightboxImg.style.transform='scale(0.8)';
        }
    });
});
</script>
@endsection
