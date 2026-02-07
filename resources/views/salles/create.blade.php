@extends('layouts.app')
@section('title','Nouvelle Salle – ESTSB')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
@endpush

@section('content')
<style>
:root{
    --bg:               linear-gradient(135deg, #0b1f2d 0%, #1d3a4d 50%, #2c5364 100%);
    --bg-dark:          linear-gradient(135deg, #000 0%, #111 50%, #222 100%);
    --card:             rgba(255,255,255,.08);
    --card-dark:        rgba(255,255,255,.05);
    --accent:           #00c9ff;
    --accent-dark:      #ffd700;
    --text:             #ffffff;
    --text-dark:        #e6e6e6;
    --input-bg:         rgba(0,0,0,.25);
    --input-bg-dark:    rgba(0,0,0,.45);
    --radius:           16px;
    --shadow:           0 8px 32px rgba(0,0,0,.37);
    --transition:       .35s cubic-bezier(.25,.8,.25,1);
}
html[data-theme="dark"]{
    --bg:var(--bg-dark);--card:var(--card-dark);--accent:var(--accent-dark);--text:var(--text-dark);
    --input-bg:var(--input-bg-dark);
}
body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;flex-direction:column;transition:background var(--transition),color var(--transition);}
main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:600px;margin:0 auto;width:100%;box-sizing:border-box;}

/* Dark-Mode Toggle */
.theme-toggle{position:fixed;top:20px;left:20px;z-index:1100;background:var(--card);border:1px solid rgba(255,255,255,.2);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--shadow);transition:transform .3s,background .3s;}
.theme-toggle:hover{transform:scale(1.1);}
.theme-toggle i{font-size:22px;color:var(--accent);}

/* Card glass */
.form-card{
    background:var(--card);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:var(--radius);
    padding:32px;
    box-shadow:var(--shadow);
    animation:fadeInUp .6s forwards;
}
@keyframes fadeInUp{to{transform:translateY(0);opacity:1;}}

/* Title */
.form-title{
    font-size:1.8rem;
    font-weight:600;
    letter-spacing:-.02em;
    background:linear-gradient(90deg,var(--accent),#fff);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:24px;
}

/* Labels */
.form-label{
    font-size:.85rem;
    font-weight:500;
    opacity:.9;
    margin-bottom:6px;
}

/* Inputs / Selects */
.form-control, .form-select{
    background:var(--input-bg);
    border:1px solid rgba(255,255,255,.3);
    color:var(--text);
    border-radius:var(--radius);
    padding:10px 14px;
    font-size:.9rem;
    backdrop-filter:blur(10px);
    transition:background .3s,border-color .3s,box-shadow .3s;
}
.form-control:focus, .form-select:focus{
    background:var(--input-bg);
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(0,201,255,.25);
    color:var(--text);
}
/* لون الـ options */
.form-select option{
    background:#121a25;
    color:var(--text);
}

/* Checkboxes glass */
.eq-list{
    display:flex;flex-wrap:wrap;gap:10px;margin-top:8px;
}
.eq-item{
    display:flex;align-items:center;gap:6px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    border-radius:20px;
    padding:6px 12px;
    font-size:.75rem;
    cursor:pointer;
    transition:background .3s;
}
.eq-item:hover{background:rgba(255,255,255,.2);}
.eq-item input{
    accent-color:var(--accent);
}

/* Buttons */
.btn-group{
    display:flex;gap:12px;justify-content:flex-end;margin-top:24px;
}
.btn{
    display:inline-flex;align-items:center;gap:6px;
    border-radius:24px;padding:10px 20px;font-size:.85rem;font-weight:500;
    border:none;cursor:pointer;transition:background .3s,transform .2s;
}
.btn-cancel{background:rgba(255,255,255,.12);color:var(--text);border:1px solid rgba(255,255,255,.2);}
.btn-cancel:hover{background:rgba(255,255,255,.2);}
.btn-save{background:var(--accent);color:#fff;border:1px solid var(--accent);}
.btn-save:hover{background:#0098c7;transform:translateY(-2px);}
</style>

<!-- Dark-Mode Toggle -->
<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <i class="bi bi-moon-stars" id="themeIcon"></i>
</button>

<main>
    <div class="form-card">
        <h2 class="form-title">Nouvelle Salle</h2>

        <form action="{{ route('salles.store') }}" method="POST">
            @csrf

            <!-- Nom -->
            <div class="mb-3">
                <label class="form-label">Nom de la salle *</label>
                <input type="text" name="nom" class="form-control" placeholder="Ex : Salle Einstein" required>
            </div>

            <!-- Capacité -->
            <div class="mb-3">
                <label class="form-label">Capacité *</label>
                <input type="number" name="capacite" class="form-control" min="1" required>
            </div>

            <!-- Type -->
            <div class="mb-3">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select" required>
                    <option value="" disabled selected>Choisir un type</option>
                    <option value="cours">Cours</option>
                    <option value="td">TD</option>
                    <option value="tp">TP</option>
                    
                </select>
            </div>

            <!-- Étage -->
            <div class="mb-3">
                <label class="form-label">Étage *</label>
                <select name="etage" class="form-select" required>
                    <option value="" disabled selected>Choisir un étage</option>
                    <option value="RdC">RdC</option>
                    <option value="1">1er</option>
                    <option value="2">2ème</option>
                    <option value="3">3ème</option>
                </select>
            </div>

            <!-- Équipements -->
            <div class="mb-4">
                <label class="form-label">Équipements</label>
                <div class="eq-list">
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="Wifi"> Wifi</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="Datashow"> Datashow</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="Tableau blanc"> Tableau blanc</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="ordinateur"> Ordinateur</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="microscope"> Microscope</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="generateur"> Générateur</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="fils électriques"> Fils électriques</label>
                    <label class="eq-item"><input type="checkbox" name="equipements[]" value="boite de pétri"> Boîte de pétri</label>
                </div>
            </div>

            <!-- Buttons -->
            <!-- Buttons -->
            <div class="btn-group">
                <a href="{{ route('salles.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-lg"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</main>

<script>
/* Dark-Mode Toggle */
const btn  = document.getElementById('themeToggle');
const icon = document.getElementById('themeIcon');
const html = document.documentElement;

// Init depuis localStorage
const currentTheme = localStorage.getItem('theme') || 'light';
html.setAttribute('data-theme', currentTheme);
updateIcon(currentTheme);

btn.addEventListener('click', () => {
    const newTheme = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateIcon(newTheme);
});

function updateIcon(theme) {
    // Mode dark = soleil (pour passer au light), Mode light = lune (pour passer au dark)
    icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
}
</script>
@endsection