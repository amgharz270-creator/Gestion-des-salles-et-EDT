<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps – {{ $filiere }} {{ $semestre }}</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px;}
        table{width:100%;border-collapse:collapse;margin-top:20px;}
        th,td{border:1px solid #333;padding:8px;text-align:center;}
        th{background:#00c9ff;color:#fff;}
        .badge-teacher {
    font-size: 11px;
    color: #0b0a0b;
    background: rgba(255,255,255,.12);
    padding: 2px 6px;
    border-radius: 4px;
    margin-top: 3px;
    display: inline-block;
}
    </style>
</head>
<body>
<h2>Emploi du temps – {{ $filiere }} {{ $semestre }}</h2>
<table>
    <thead>
        <tr><th>Heure</th><th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th><th>Vendredi</th><th>Samedi</th></tr>
    </thead>
    <tbody>
    @php
    $slots = ['08:30'=>'08:30-10:25','10:35'=>'10:35-12:30','14:00'=>'14:00-15:55','16:05'=>'16:05-18:00'];
    $plan = [];
    foreach ($seances as $sc) {
        $jour  = \Carbon\Carbon::parse($sc->date)->format('N');
        $heure = \Carbon\Carbon::parse($sc->heure_debut)->format('H:i');
        $plan[$jour][$heure] = $sc;
    }
@endphp
   @foreach($slots as $debut => $plage)
    <tr>
        <td><strong>{{ $plage }}</strong></td>
        @foreach(range(1,6) as $num)
            @php $sc = $plan[$num][$debut] ?? null @endphp
            <td>
                @if($sc)
                    {{ $sc->module->intitule }} | {{ $sc->salle->nom }}
                    <br>
                    <span class="badge-teacher">{{'Pr.'. $sc->enseignant->nom }} {{ $sc->enseignant->prenom }}</span>
                @else
                    –
                @endif
            </td>
        @endforeach
    </tr>
@endforeach
    </tbody>
</table>
</body>
</html>