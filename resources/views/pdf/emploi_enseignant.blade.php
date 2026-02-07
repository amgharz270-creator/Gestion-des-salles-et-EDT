<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Emploi du temps – {{ $enseignant->nom }} {{ $enseignant->prenom }}</title>
    <style>
    body{font-family:'Inter',sans-serif;margin:40px;color:#222;}
    h1{margin-bottom:10px;font-size:1.8rem;}
    .subtitle{margin-bottom:30px;font-size:1.1rem;color:#555;}
    table{width:100%;border-collapse:collapse;margin-top:20px;}
    th,td{border:1px solid #0e0d0d;padding:10px;text-align:center;vertical-align:middle;}
    th{background:#f5f5f5;font-weight:600;}
    .badge-module{;color:#1976d2;padding:4px 8px;border-radius:6px;font-size:.75rem;display:inline-block;margin-bottom:4px;}
    .badge-salle{;color:#f57c00;padding:4px 8px;border-radius:6px;font-size:.75rem;display:inline-block;}
    .empty{color:#9e9e9e;}
</style>
</head>
<body>
    <h1>Emploi du temps</h1>
    <div class="subtitle">{{ $enseignant->nom }} {{ $enseignant->prenom }}</div>

    @php
$slots = ['08:30'=>'08:30-10:25','10:35'=>'10:35-12:30','14:00'=>'14:00-15:55','16:05'=>'16:05-18:00'];
$days  = [1=>'Lundi',2=>'Mardi',3=>'Mercredi',4=>'Jeudi',5=>'Vendredi',6=>'Samedi'];
@endphp

    <table>
    <thead>
        <tr>
            <th>Heure</th>
            @foreach($days as $d) <th>{{ $d }}</th> @endforeach
        </tr>
    </thead>
<tbody>
            @foreach($slots as $debut => $plage)
    <tr>
        <td><strong>{{ $plage }}</strong></td>
        @foreach(range(1,6) as $num)
            @php $sc = $plan[$num][$debut] ?? null @endphp
           <td>
    @if($sc)
        <div class="badge-module">{{ $sc->module->intitule }}</div>
        <div class="badge-salle">{{ $sc->salle->nom }}</div>
        <div style="font-size:10px;color:#555;margin-top:4px;">
            {{ $sc->module->semestre->filiere ?? '-' }} · {{ $sc->module->semestre->nom ?? '-' }}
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
                                
</body>
</html>