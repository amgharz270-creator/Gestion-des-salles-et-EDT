@extends('layouts.app')
@section('title','Gestion des Salles – ESTSB')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css " rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined " rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css ">
@endpush

@section('content')
<style>
:root{
    --bg:linear-gradient(135deg, #0b1f2d 0%, #1d3a4d 50%, #2c5364 100%);
    --bg-dark:linear-gradient(135deg, #000 0%, #111 50%, #222 100%);
    --card:rgba(255,255,255,.08);
    --card-dark:rgba(255,255,255,.05);
    --accent:#00c9ff;
    --accent-dark:#ffd700;
    --text:#ffffff;
    --text-dark:#e6e6e6;
    --shadow:0 8px 32px rgba(0,0,0,.37);
    --radius:12px;
    --transition:.35s cubic-bezier(.25,.8,.25,1);
}
html[data-theme="dark"]{--bg:var(--bg-dark);--card:var(--card-dark);--accent:var(--accent-dark);--text:var(--text-dark);}
.navbar, header, nav{display:none !important;}
body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;flex-direction:column;transition:background var(--transition),color var(--transition);}
main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:1200px;margin:0 auto;width:100%;box-sizing:border-box;}

/* Dark-Mode Toggle */
.theme-toggle{position:fixed;top:20px;left:20px;z-index:1100;background:var(--card);border:1px solid rgba(255,255,255,.2);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--shadow);transition:transform .3s,background .3s;}
.theme-toggle:hover{transform:scale(1.1);}
.theme-toggle span{font-size:22px;color:var(--accent);}

/* Top-Actions (أزرار فأعلى اليمين) */
.top-actions{position:fixed;top:20px;right:80px;z-index:1100;display:flex;gap:12px;}
.btn-top{display:inline-flex;align-items:center;gap:6px;background:var(--card);border:1px solid rgba(255,255,255,.2);color:var(--text);border-radius:24px;padding:8px 16px;font-size:.8rem;font-weight:500;text-decoration:none;backdrop-filter:blur(10px);box-shadow:var(--shadow);transition:background .3s, color .3s, transform .2s;}
.btn-top:hover{background:var(--accent);color:#fff;transform:translateY(-2px);}

/* Top-bar */
.top-bar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:32px;}
.top-bar div{flex:1;}
.top-bar h1{font-size:2rem;font-weight:600;letter-spacing:-.02em;background:linear-gradient(90deg,var(--accent),#fff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.top-bar p{font-size:1rem;opacity:.8;}

/* Navigation Tabs (glassmorphism) */
.page-tabs{
    display:flex;
    gap:12px;
    margin-bottom:30px;
}
.tab-link{
    flex:1;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    background:var(--card);
    border:1px solid rgba(255,255,255,.2);
    color:var(--text);
    border-radius:var(--radius);
    padding:12px 20px;
    font-size:.9rem;
    font-weight:500;
    text-decoration:none;
    backdrop-filter:blur(10px);
    box-shadow:var(--shadow);
    transition:background .3s, color .3s, transform .2s;
}
.tab-link:hover{background:rgba(255,255,255,.12);}
.tab-link.active{background:var(--accent);color:#fff;border-color:var(--accent);transform:translateY(-2px);}

/* Salles Grid */
.salles-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-top:30px;}
.salle-card{
    background:var(--card);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:var(--radius);
    padding:24px;
    display:flex;
    flex-direction:column;
    gap:12px;
    box-shadow:var(--shadow);
    transform:translateY(30px);opacity:0;
    animation:fadeInUp .6s forwards;
    transition:transform var(--transition),background var(--transition),box-shadow var(--transition);
}
.salle-card:hover{transform:translateY(-6px) scale(1.02);background:rgba(255,255,255,.12);box-shadow:0 12px 40px rgba(0,0,0,.5);}
.salle-card:nth-child(1){animation-delay:.1s;}
.salle-card:nth-child(2){animation-delay:.2s;}
.salle-card:nth-child(3){animation-delay:.3s;}
.salle-card:nth-child(4){animation-delay:.4s;}
@keyframes fadeInUp{to{transform:translateY(0);opacity:1;}}

/* Header */
.salle-header{display:flex;align-items:center;gap:10px;}
.salle-icon{font-size:20px;color:var(--accent);}
.salle-name{flex:1;font-size:1.1rem;font-weight:500;}
.salle-badge{
    padding:4px 10px;
    border-radius:16px;
    font-size:.7rem;
    font-weight:600;
    color:#fff;
    backdrop-filter:blur(10px);
    box-shadow:var(--shadow);
}
.salle-badge.disponible{background:rgba(40,167,69,.85);border:1px solid rgba(40,167,69,.5);}
.salle-badge.occupe{background:rgba(220,53,69,.85);border:1px solid rgba(220,53,69,.5);}

/* Infos */
.salle-meta{font-size:.8rem;opacity:.8;display:flex;gap:12px;flex-wrap:wrap;}
.salle-meta span{display:flex;align-items:center;gap:4px;}

/* Équipements */
.salle-equipements{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;}
.eq-badge{
    display:inline-flex;
    align-items:center;
    gap:4px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:var(--text);
    border-radius:14px;
    padding:4px 8px;
    font-size:.65rem;
    font-weight:500;
    backdrop-filter:blur(10px);
    transition:background .3s, transform .2s;
}
.eq-badge:hover{background:rgba(255,255,255,.2);transform:translateY(-1px);}
.eq-badge i{font-size:12px;color:var(--accent);}
/* Actions (نفس الطول والعرض) */


/* Conteneur des boutons d'action */
.card-actions {
    display: flex;
    gap: 10px;
    margin-top: 16px;
}

.btn-wrapper {
    flex: 1;  /* Les deux wrappers prennent la même largeur */
}

.btn-wrapper form {
    display: block;  /* Ou flex, mais pas nécessaire */
    width: 100%;
}

.btn-card {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    color: var(--text);
    border-radius: 20px;
    padding: 10px 14px;
    font-size: .75rem;
    font-weight: 500;
    text-decoration: none;
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow);
    transition: background .3s, color .3s, transform .2s;
    min-height: 38px;
    text-align: center;
    width: 100%;  /* Prend toute la largeur du parent */
    border: none; /* Pour le bouton */
    cursor: pointer;
}

.btn-card:hover {
    transform: translateY(-2px);
}

.btn-edit:hover {
    background: var(--accent);
    color: #fff;
    border-color: var(--accent);
}

.btn-delete:hover {
    background: rgba(220,53,69,.7);
    color: #fff;
    border-color: rgba(220,53,69,.5);
}

/* Logout */
.logout-float{position:fixed;top:20px;right:30px;z-index:1100;}
.logout-icon{
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);
    border-radius:50%;
    width:44px;
    height:44px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition:background .3s,border-color .3s;
    box-shadow:var(--shadow);
}
.logout-icon:hover{background:rgba(255,255,255,.2);border-color:rgba(255,255,255,.35);}

/* Responsive */
@media (max-width:768px){
    .top-actions{position:static;margin:20px auto 0;justify-content:center;}
}
 

</style>

<!-- Dark-Mode Toggle -->
<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <i class="bi bi-moon-stars" id="themeIcon" style="font-size: 22px; color: var(--accent);"></i>
</button>

<!-- Logout -->
<div class="logout-float">
    <a href="{{ url('/') }}" class="logout-icon" title="Retour à l'accueil">
        <i class="bi bi-house-door" style="font-size: 20px;"></i>
    </a>
</div>

<!-- Top Actions -->
<div class="top-actions">
    <a href="{{ route('salles.create') }}" class="btn-top btn-add">
        <i class="bi bi-plus-circle"></i> Ajouter une salle
    </a>
</div>

<main>
    <div class="top-bar">
        <div>
            <h1>Salles <small class="text-muted">ESTSB</small></h1>
            <p>Gestion complète des salles de l’école – filtrage, réservation et disponibilité en temps réel.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="page-tabs">
        <a href="{{ url()->current() }}?tab=salles" class="tab-link {{ request('tab') !== 'emploi' ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Salles
        </a>
        <a href="{{ url()->current() }}?tab=emploi" class="tab-link {{ request('tab') === 'emploi' ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Emploi du temps
        </a>
    </div>

    <!-- المحتوى حسب التاب -->
    @if(request('tab') === 'emploi')
        <!-- محتوى Emploi du temps -->
        <div class="emploi-container">
            <h2>Emploi du temps</h2>
            <p>Aucune réservation pour le moment.</p>
            @php
    $filiere  = session('filiere', 'GI');
    $semestre = session('semestre', 'S1');
@endphp

<a href="{{ route('reservations.create', ['filiere' => $filiere, 'semestre' => $semestre]) }}"
   class="btn-top btn-reserv">
    <i class="bi bi-calendar-plus"></i> Ajouter une réservation
</a>
{{-- Bouton génération automatique --}}
<form action="{{ route('emploi.generer-auto', [$filiere, $semestre]) }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn-top" style="background:linear-gradient(135deg, #28a745, #20c997);border:none;" onclick="return confirm('Cela va supprimer l\'emploi du temps actuel et en générer un nouveau. Continuer ?')">
        <i class="bi bi-magic"></i> Générer auto
    </button>
</form>

{{-- Affichage des conflits s'il y en a --}}
@if(session('conflits'))
    <div style="background:rgba(220,53,69,0.2);border:1px solid rgba(220,53,69,0.5);border-radius:12px;padding:16px;margin:20px 0;">
        <h5 style="color:#dc3545;margin-bottom:10px;"><i class="bi bi-exclamation-triangle"></i> Conflits détectés</h5>
        <ul style="margin:0;padding-left:20px;">
            @foreach(session('conflits') as $module => $raisons)
                <li style="margin-bottom:8px;">
                    <strong>{{ $module }}:</strong> {{ $raisons->implode(', ') }}
                </li>
            @endforeach
        </ul>
    </div>
@endif
        </div>
    @else
        <!-- محتوى Salles -->
        <div id="salles-grid" class="salles-grid">
            @forelse($salles as $salle)
            <div class="salle-card" data-type="{{ $salle->type }}" data-etage="{{ $salle->etage }}">
                <div class="salle-header">
                    <i class="bi bi-door-open salle-icon"></i>
                    <span class="salle-name">{{ $salle->nom }}</span>
                    @php
    $dateAujourdhui = now()->format('Y-m-d');
    $estOccupee = \App\Models\EmploiDuTemps::where('salle_id', $salle->id)
        ->where('date', $dateAujourdhui)
        ->exists();
@endphp

<span class="salle-badge {{ $estOccupee ? 'occupe' : 'disponible' }}">
    {{ $estOccupee ? 'Busy' : 'Free' }}
</span>
                </div>
                <div class="salle-meta">
                    <span><i class="bi bi-people-fill"></i> {{ $salle->capacite }}</span>
                    <span><i class="bi bi-tag-fill"></i> {{ ucfirst($salle->type) }}</span>
                    <span><i class="bi bi-geo-alt-fill"></i> {{ $salle->etage ?? 'RdC' }}</span>
                </div>
                <div class="salle-equipements">
                    @php
                        $eqs = is_array($salle->equipements) ? $salle->equipements : (json_decode($salle->equipements, true) ?? []);
                    @endphp
                    @foreach($eqs as $eq)
                        <span class="eq-badge"><i class="bi bi-check-circle-fill"></i> {{ $eq }}</span>
                    @endforeach
                </div>
                <div class="card-actions">
    <div class="btn-wrapper">
        <a href="{{ route('salles.edit', $salle) }}" class="btn-card btn-edit">
            <i class="bi bi-pencil-square"></i> Modifier
        </a>
    </div>
    <div class="btn-wrapper">
        <form action="{{ route('salles.destroy', $salle) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="btn-card btn-delete">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </form>
    </div>
</div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">Aucune salle ne correspond aux filtres.</div>
            </div>
            @endforelse
        </div>
    @endif
</main>

<!-- Scripts -->
<script>
const btn = document.getElementById('themeToggle');
const icon = document.getElementById('themeIcon');
const html = document.documentElement;
const currentTheme = localStorage.getItem('theme') || 'light';
html.setAttribute('data-theme', currentTheme);
icon.className = currentTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
btn.addEventListener('click', () => {
    const newTheme = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    icon.className = newTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
});
</script>
@endsection   