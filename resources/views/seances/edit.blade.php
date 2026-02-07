@extends('layouts.app')
@section('title', 'Modifier Séance – ESTSB')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
@endpush

@section('content')
<style>
:root{
    --bg:linear-gradient(135deg, #0b1f2d 0%, #1d3a4d 50%, #2c5364 100%);
    --card:rgba(255,255,255,.08);
    --accent:#00c9ff;
    --text:#ffffff;
    --shadow:0 8px 32px rgba(0,0,0,.37);
    --radius:12px;
}
body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;}
main{padding:calc(70px + 2rem) 30px 40px;max-width:600px;margin:0 auto;}

.form-card{
    background:var(--card);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:var(--radius);
    padding:32px;
    box-shadow:var(--shadow);
}

.form-title{
    font-size:1.8rem;
    font-weight:600;
    background:linear-gradient(90deg,var(--accent),#fff);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:24px;
}

.form-label{font-size:.85rem;font-weight:500;margin-bottom:6px;}

.form-control, .form-select{
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:var(--text);
    border-radius:var(--radius);
    padding:10px 14px;
}
.form-control:focus, .form-select:focus{
    background:rgba(255,255,255,.15);
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(0,201,255,.25);
    color:var(--text);
}

.form-select option{background:#1a3a4a;color:#fff;}

.btn-group-actions{display:flex;gap:12px;justify-content:flex-end;margin-top:24px;}
.btn-form{
    display:inline-flex;align-items:center;gap:6px;
    border-radius:24px;padding:10px 20px;font-size:.85rem;font-weight:500;
    border:none;cursor:pointer;transition:all .3s;
}
.btn-cancel{background:rgba(255,255,255,.12);color:var(--text);}
.btn-cancel:hover{background:rgba(255,255,255,.2);}
.btn-submit{background:var(--accent);color:#fff;}
.btn-submit:hover{background:#0098c7;transform:translateY(-2px);}

.alert-error{
    background:rgba(220,53,69,.2);
    border:1px solid rgba(220,53,69,.5);
    color:#fff;
    border-radius:12px;
    padding:16px;
    margin-bottom:20px;
}
</style>

<main>
    <div class="form-card">
        <h2 class="form-title">Modifier la séance</h2>

        @if(session('error'))
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('seances.update', $seance) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Module -->
            <div class="mb-3">
                <label class="form-label">Module *</label>
                <select name="module_id" class="form-select" required>
                    <option value="">Sélectionner un module</option>
                    @foreach($modules as $module)
                        <option value="{{ $module->id }}" {{ (old('module_id', $seance->module_id) == $module->id) ? 'selected' : '' }}>
                            {{ $module->intitule }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Salle -->
            <div class="mb-3">
                <label class="form-label">Salle *</label>
                <select name="salle_id" class="form-select" required>
                    <option value="">Sélectionner une salle</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle->id }}" {{ (old('salle_id', $seance->salle_id) == $salle->id) ? 'selected' : '' }}>
                            {{ $salle->nom }} ({{ $salle->type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Professeur -->
            <div class="mb-3">
                <label class="form-label">Professeur *</label>
                <select name="enseignant_id" class="form-select" required>
                    <option value="">Sélectionner un professeur</option>
                    @foreach($enseignants as $prof)
                        <option value="{{ $prof->id }}" {{ (old('enseignant_id', $seance->enseignant_id) == $prof->id) ? 'selected' : '' }}>
                            {{ $prof->nom }} {{ $prof->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" name="date" class="form-control" 
                       value="{{ old('date', $seance->date) }}" required>
            </div>

            <!-- Heures -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Heure début *</label>
                    <select name="heure_debut" class="form-select" required>
                        @foreach(['08:30', '10:35', '12:30', '14:00', '16:05'] as $h)
                            <option value="{{ $h }}" {{ (old('heure_debut', substr($seance->heure_debut, 0, 5)) == $h) ? 'selected' : '' }}>
                                {{ $h }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Heure fin *</label>
                    <select name="heure_fin" class="form-select" required>
                        @foreach(['10:25', '12:30', '14:00', '15:55', '18:00'] as $h)
                            <option value="{{ $h }}" {{ (old('heure_fin', substr($seance->heure_fin, 0, 5)) == $h) ? 'selected' : '' }}>
                                {{ $h }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Boutons -->
            <div class="btn-group-actions">
                <a href="{{ url()->previous() }}" class="btn-form btn-cancel">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn-form btn-submit">
                    <i class="bi bi-check-circle"></i> Modifier
                </button>
            </div>
        </form>
    </div>
</main>
@endsection