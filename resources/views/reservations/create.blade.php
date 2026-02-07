@extends('layouts.app')
@section('title','Nouvelle Réservation – ESTSB')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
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
main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:800px;margin:0 auto;width:100%;box-sizing:border-box;}

/* Dark-Mode Toggle */
.theme-toggle{position:fixed;top:20px;left:20px;z-index:1100;background:var(--card);border:1px solid rgba(255,255,255,.2);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--shadow);transition:transform .3s,background .3s;}
.theme-toggle:hover{transform:scale(1.1);}
.theme-toggle i{font-size:22px;color:var(--accent);}

/* Form Card (glassmorphism) */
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

/* Titre */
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

/* Inputs */
.form-control, .form-select{
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:var(--text);
    border-radius:var(--radius);
    padding:10px 14px;
    font-size:.9rem;
    backdrop-filter:blur(10px);
    transition:background .3s,border-color .3s,box-shadow .3s;
}
.form-control:focus, .form-select:focus{
    background:rgba(255,255,255,.15);
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(0,201,255,.25);
    color:var(--text);
}

.form-select option{background:#1a3a4a;color:#fff;}

/* Alertes */
.alert-error{
    background:rgba(220,53,69,.2);
    border:1px solid rgba(220,53,69,.5);
    color:#fff;
    border-radius:12px;
    padding:16px;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:10px;
}
.alert-success{
    background:rgba(40,167,69,.2);
    border:1px solid rgba(40,167,69,.5);
    color:#fff;
    border-radius:12px;
    padding:16px;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:10px;
}

/* Boutons */
.btn-group-actions{display:flex;gap:12px;justify-content:flex-end;margin-top:24px;}
.btn-form{
    display:inline-flex;align-items:center;gap:6px;
    border-radius:24px;padding:10px 20px;font-size:.85rem;font-weight:500;
    text-decoration:none;border:none;cursor:pointer;transition:background .3s, transform .2s;
}
.btn-cancel{background:rgba(255,255,255,.12);color:var(--text);border:1px solid rgba(255,255,255,.2);}
.btn-cancel:hover{background:rgba(255,255,255,.2);}
.btn-submit{background:var(--accent);color:#fff;border:1px solid var(--accent);}
.btn-submit:hover{background:#0098c7;transform:translateY(-2px);}
</style>

<!-- Dark-Mode Toggle -->
<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <i class="bi bi-moon-stars" id="themeIcon"></i>
</button>

<main>
    <div class="form-card">
        <h2 class="form-title">Nouvelle Réservation</h2>
        {{-- Message d'erreur --}}
@if(session('error'))
    <div class="alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i> 
        <div>
            <strong>Conflit détecté :</strong><br>
            {{ session('error') }}
        </div>
    </div>

    {{-- Salles disponibles si conflit de salle --}}
    @if(!empty($sallesDisponibles) && count($sallesDisponibles) > 0)
        <div class="salles-disponibles" style="background:rgba(40,167,69,.1);border:1px solid rgba(40,167,69,.3);border-radius:12px;padding:16px;margin-bottom:20px;">
            <h5 style="color:#28a745;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-check-circle-fill"></i>
                Salles disponibles pour ce créneau
            </h5>
            
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                @foreach($sallesDisponibles as $salleDispo)
                    <button type="button" 
                            class="btn-salle-dispo"
                            onclick="selectionnerSalle({{ $salleDispo->id }}, '{{ $salleDispo->nom }}')"
                            style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:20px;padding:8px 16px;color:var(--text);cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:6px;">
                        <i class="bi bi-door-open"></i>
                        {{ $salleDispo->nom }}
                        <small style="opacity:.7;">({{ $salleDispo->type }})</small>
                    </button>
                @endforeach
            </div>
            
            <p style="margin-top:12px;font-size:.8rem;opacity:.8;">
                <i class="bi bi-info-circle"></i>
                Cliquez sur une salle pour la sélectionner automatiquement
            </p>
        </div>
    @elseif(!empty($sallesDisponibles) && count($sallesDisponibles) == 0)
        <div class="alert-warning" style="background:rgba(255,193,7,.1);border:1px solid rgba(255,193,7,.3);border-radius:12px;padding:16px;margin-bottom:20px;color:#ffc107;">
            <i class="bi bi-exclamation-circle-fill"></i>
            <strong>Aucune salle disponible</strong> à ce créneau horaire.
            Essayez un autre créneau.
        </div>
    @endif
@endif

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i> 
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('reservations.store') }}" method="POST">
            @csrf

            <!-- Salle -->
            <div class="mb-3">
                <label class="form-label">Salle *</label>
                <select name="salle_id" class="form-select" required>
                    <option value="">Sélectionner une salle</option>
                    @foreach(\App\Models\Salle::orderBy('nom')->get() as $salle)
                        <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                            {{ $salle->nom }} ({{ $salle->etage }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Module -->
            <div class="mb-3">
                <label class="form-label">Module *</label>
                <select name="module_id" class="form-select uniform" required>
    <option value="">Sélectionner un module</option>
    @foreach($modules as $module)
        <option value="{{ $module->id }}">{{ $module->intitule }}</option>
    @endforeach
</select>
            </div>

            <!-- Professeur -->
            <div class="mb-3">
                <label class="form-label">Prof *</label>
                <select name="enseignant_id" class="form-select" required>
                    <option value="">Sélectionner un professeur</option>
                    @foreach(\App\Models\Enseignant::orderBy('nom')->get() as $prof)
                        <option value="{{ $prof->id }}" {{ old('enseignant_id') == $prof->id ? 'selected' : '' }}>
                            {{ $prof->nom }} {{ $prof->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

             <!-- Date -->
            <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <!-- Heures -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Heure de début *</label>
                    <input type="time" name="heure_debut" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Heure de fin *</label>
                    <input type="time" name="heure_fin" class="form-control" required>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Détails de la réservation...">{{ old('description') }}</textarea>
            </div>

            <!-- Boutons -->
            <div class="btn-group-actions">
                <a href="{{ url()->previous() }}" class="btn-form btn-cancel">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn-form btn-submit">
                    <i class="bi bi-check-circle"></i> Réserver
                </button>
            </div>
        </form>
    </div>
</main>

<script>
/* Dark-Mode Toggle */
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
// Fonction pour sélectionner une salle disponible
// Sélection automatique d'une salle disponible
function selectionnerSalle(salleId, salleNom) {
    // Trouver le select des salles
    const selectSalle = document.querySelector('select[name="salle_id"]');
    
    // Sélectionner la valeur
    selectSalle.value = salleId;
    
    // Effet visuel de confirmation
    selectSalle.style.borderColor = '#28a745';
    selectSalle.style.boxShadow = '0 0 0 3px rgba(40,167,69,.25)';
    
    // Feedback à l'utilisateur
    const btnClique = event.target.closest('.btn-salle-dispo');
    
    // Réinitialiser tous les boutons
    document.querySelectorAll('.btn-salle-dispo').forEach(btn => {
        btn.style.background = 'rgba(255,255,255,.1)';
        btn.style.borderColor = 'rgba(255,255,255,.2)';
    });
    
    // Mettre en surbrillance le bouton sélectionné
    btnClique.style.background = 'rgba(40,167,69,.3)';
    btnClique.style.borderColor = '#28a745';
    
    // Message temporaire (optionnel)
    console.log(`Salle "${salleNom}" sélectionnée`);
}

// Optionnel : Animation au chargement si conflit
@if(session('error') && !empty($sallesDisponibles))
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll vers les salles disponibles
        const sallesDiv = document.querySelector('.salles-disponibles');
        if(sallesDiv) {
            sallesDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
@endif
</script>
@endsection
