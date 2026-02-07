<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi – {{ $enseignant->nom }} {{ $enseignant->prenom }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        :root{
            --bg:       linear-gradient(135deg, #0d1b2a 0%, #1b263b 100%);
            --glass:    rgba(255,255,255,.06);
            --border:   rgba(255,255,255,.12);
            --accent:   #00c9ff;
            --accent2:  #ffd700;
            --text:     #ffffff;
            --text2:    #e0e0e0;
            --shadow:   0 12px 40px rgba(0,0,0,.45);
            --radius:   16px;
            --trans:    .35s cubic-bezier(.25,.8,.25,1);
        }
        html.dark{--bg:#000;--glass:rgba(255,255,255,.05);--accent:#ffd700;--text:#e6e6e6;}
        body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;display:flex;flex-direction:column;transition:background var(--trans),color var(--trans);}
        main{padding:2rem 1rem 3rem;flex:1;max-width:1300px;margin:auto;width:100%;box-sizing:border-box;}
        .glass-card{background:var(--glass);backdrop-filter:blur(14px);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);}
        .logout-float{position:fixed;top:20px;right:20px;z-index:1100;}
        .btn-logout{all:unset;width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.20);border-radius:50%;cursor:pointer;transition:all .3s ease;box-shadow:0 8px 32px rgba(0,0,0,.37);}
        .btn-logout:hover{background:var(--accent);border-color:var(--accent);transform:scale(1.1) rotate(90deg);}
        .btn-logout span{font-size:22px;color:var(--accent);transition:color .3s ease;}
        .btn-logout:hover span{color:#fff;}
        .page-title{font-size:2rem;font-weight:600;letter-spacing:-.5px;}
        .page-subtitle{font-size:1.15rem;color:var(--text2);margin-top:.25rem;}
        .week-nav{display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:1.5rem;}
        .week-nav a{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--border);border-radius:50px;background:transparent;color:var(--text2);font-size:.9rem;font-weight:500;transition:all var(--trans);}
        .week-nav a:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
        .week-table{width:100%;border-collapse:collapse;}
        .week-table th{background:rgba(0,201,255,.18);padding:14px;font-weight:600;font-size:.95rem;text-transform:uppercase;letter-spacing:.5px;}
        .week-table td{padding:10px;border:1px solid var(--border);vertical-align:middle;min-width:140px;}
        .badge{display:inline-flex;align-items:center;gap:.3rem;padding:.35rem .65rem;font-size:.75rem;font-weight:500;border-radius:8px;}
        .badge-module{background:rgba(0,201,255,.20);color:var(--accent);}
        .badge-salle{background:rgba(255,215,0,.15);color:var(--accent2);}
        .badge-meta{background:rgba(255,255,255,.12);color:var(--accent2);font-size:.7rem;margin-top:4px;padding:2px 6px;border-radius:4px;}
        .empty{color:var(--text2);opacity:.5;}
        @media (max-width:768px){.desktop-only{display:none;}.mobile-card{background:var(--glass);border:1px solid var(--border);border-radius:var(--radius);padding:1rem;margin-bottom:1rem;}}
        .dark-toggle{position:fixed;bottom:20px;right:20px;z-index:1100;}
        .dark-toggle button{all:unset;width:44px;height:44px;display:flex;align-items:center;justify-content:center;background:var(--glass);border:1px solid var(--border);border-radius:50%;cursor:pointer;transition:all var(--trans);}
        .dark-toggle button:hover{background:var(--accent);border-color:var(--accent);}
        .dark-toggle span{font-size:20px;color:var(--accent);}
    </style>
</head>
<body>
@php
use Carbon\Carbon;
/* 1) créneaux */
$slots = ['08:30'=>'08:30-10:25','10:35'=>'10:35-12:30','14:00'=>'14:00-15:55','16:05'=>'16:05-18:00'];
$days  = [1=>'Lundi',2=>'Mardi',3=>'Mercredi',4=>'Jeudi',5=>'Vendredi',6=>'Samedi'];

/* 2) plan [jour][heure] */
$plan = [];
foreach($seances as $s){
    $jour  = Carbon::parse($s->date)->format('N');
    $heure = Carbon::parse($s->heure_debut)->format('H:i');
    $plan[$jour][$heure] = $s;
}

/* 3) dates of current week (lun…sam) */
$weekOffset = (int) request('week', 0);
$startOfWeek = now()->addWeeks($weekOffset)->startOfWeek();
$weekMap = [];
for ($i = 1; $i <= 6; $i++) $weekMap[$i] = $startOfWeek->copy()->addDays($i - 1);
@endphp

{{-- logout --}}
<form method="POST" action="{{ route('logout') }}" class="logout-float">
    @csrf
    <button type="submit" class="btn-logout" title="Déconnexion">
        <span class="material-symbols-outlined">logout</span>
    </button>
</form>

{{-- dark mode toggle --}}
<div class="dark-toggle">
    <button onclick="document.documentElement.classList.toggle('dark')" title="Dark mode">
        <span class="material-symbols-outlined">dark_mode</span>
    </button>
</div>

<main>
    <div class="text-center mb-5">
        <h1 class="page-title">Emploi du temps</h1>
        <div class="page-subtitle">{{ $enseignant->nom }} {{ $enseignant->prenom }}</div>
    </div>

    {{-- navigation semaine --}}
    <div class="week-nav">
        <a href="{{ request()->fullUrlWithQuery(['week' => $weekOffset - 1]) }}">
            <span class="material-symbols-outlined">chevron_left</span>Semaine précédente
        </a>
        <span class="fw-semibold mx-3">
            @if($weekOffset == 0) Semaine actuelle @else Semaine {{ $weekOffset > 0 ? '+'.$weekOffset : $weekOffset }} @endif
        </span>
        <a href="{{ request()->fullUrlWithQuery(['week' => $weekOffset + 1]) }}">
            Semaine suivante<span class="material-symbols-outlined">chevron_right</span>
        </a>
    </div>

    {{-- tableau glass --}}
    <div class="glass-card p-3">
        <div class="table-responsive">
            <table class="week-table text-center">
                <thead>
                    <tr>
                        <th>Heure</th>
                        @foreach($days as $num=>$lib)
                            <th>{{ $lib }}<br><small>{{ $weekMap[$num]->format('d/m') }}</small></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($slots as $debut=>$plage)
                    <tr>
                        <td class="fw-bold">{{ $plage }}</td>
                        @foreach($days as $num=>$lib)
                            @php $sc = $plan[$num][$debut] ?? null; @endphp
                            <td class="{{ $sc?'table-primary':'' }}">
                                @if($sc)
                                    <div class="badge badge-module mb-1">
                                        <span class="material-symbols-outlined">school</span>
                                        {{ $sc->module->intitule }}
                                    </div>
                                    <div class="badge badge-salle">
                                        <span class="material-symbols-outlined">door_open</span>
                                        {{ $sc->salle->nom }}
                                    </div>
                                    <div class="badge-meta">
    {{ $sc->module->semestre->nom ?? '-' }} · {{ $sc->module->semestre->filiere ?? '-' }}
</div>
                                @else
                                    <span class="empty">–</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- boutons télécharger --}}
    <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="{{ route('enseignant.emploi.download', ['enseignant'=>$enseignant,'format'=>'pdf']) }}"
           class="btn btn-primary d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined">download</span>
            Télécharger PDF
        </a>
        <a href="{{ route('enseignant.emploi.download', ['enseignant'=>$enseignant,'format'=>'excel']) }}"
           class="btn btn-success d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined">table</span>
            Télécharger CSV
        </a>
    </div>
</main>
</body>
</html>