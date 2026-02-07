@extends('layouts.app')
@section('title','Emploi du temps – ESTSB')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
@endpush

@section('content')
<style>
:root{--bg:linear-gradient(135deg,#0b1f2d,#2c5364);--card:rgba(255,255,255,.08);--accent:#00c9ff;--text:#fff;}
html.dark{--bg:#000;--card:rgba(255,255,255,.05);--accent:#ffd700;--text:#e6e6e6;}
body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;flex-direction:column;}
main{padding:100px 30px 40px;flex:1;max-width:1200px;margin:auto;}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;}
.btn-add{background:var(--accent);color:#fff;border-radius:24px;padding:10px 20px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;font-size:.9rem;font-weight:500;}
#calendar{background:var(--card);border-radius:16px;padding:20px;box-shadow:0 8px 32px rgba(0,0,0,.37);}
</style>

<div class="top-bar">
    <h1>Emploi du temps</h1>
    <a href="{{ route('emploi.create') }}" class="btn-add">
        <span class="material-symbols-outlined">add</span> Nouveau créneau
    </a>
</div>

<div id="calendar"></div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const events = @json(
        $events->map(fn($e)=>([
            'title' => $e->module->intitule.' - '.$e->enseignant->nom.' ('.$e->salle->nom.')',
            'start' => $e->date.'T'.$e->heure_debut,
            'end'   => $e->date.'T'.$e->heure_fin,
            'color' => '#00c9ff',
            'url'   => '{{ url("/emploi") }}/'+$e->id+'/edit'
        ]))
    );

    const cal = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'timeGridWeek',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridWeek,dayGridMonth'
        },
        slotMinTime: '08:30:00',
        slotMaxTime: '18:30:00',
        events: events
    });
    cal.render();
});
</script>
@endsection