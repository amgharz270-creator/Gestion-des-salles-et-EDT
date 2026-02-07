<main>
    @php
        $salles = \App\Models\Salle::all();
    @endphp
    @include('salles.index')
</main>

@if(request('tab') === 'emploi')
   @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

    {{-- Navigation hebdomadaire --}}
    <div class="week-nav" style="display:flex;justify-content:center;gap:12px;margin-bottom:20px;">
        @php
            $current = $week ?? 0;
            $prev = $current - 1;
            $next = $current + 1;
        @endphp
        <a href="{{ route('coordinateur-info.semestre', [$filiere, $semestre]) . '?tab=emploi&week='.$prev }}"
           class="btn-nav">
            <i class="bi bi-chevron-left"></i> 
        </a>
        <span class="btn-nav active">Semaine {{ $current === 0 ? 'actuelle' : ($current > 0 ? '+'.abs($current) : $current) }}</span>
        <a href="{{ route('coordinateur-info.semestre', [$filiere, $semestre]) . '?tab=emploi&week='.$next }}"
           class="btn-nav">
             <i class="bi bi-chevron-right"></i>
        </a>
    </div>
    
    <style>
        .btn-nav{
            background:var(--card);
            border:1px solid rgba(255,255,255,.2);
            border-radius:24px;
            padding:8px 16px;
            color:var(--text);
            text-decoration:none;
            display:inline-flex;align-items:center;gap:6px;
            font-size:.85rem;font-weight:500;
            transition:background .3s;
        }
        .btn-nav:hover{background:rgba(255,255,255,.15);}
        .btn-nav.active{background:var(--accent);color:#fff;border-color:var(--accent);}
    </style>

    {{-- الجدول الأسبوعي - Style moderne --}}
    <div class="week-table" style="background:var(--card);border-radius:16px;padding:20px;">
        <table class="emploi-table">
            <thead>
                <tr>
                    <th class="heure-col">HEURE</th>
                    @foreach($start->daysUntil($end) as $day)
                        <th>
                            <div class="day-name">{{ $day->locale('fr')->isoFormat('dddd') }}</div>
                            <div class="day-date">{{ $day->format('d/m') }}</div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $creneaux = ['08:30-10:25','10:35-12:30','12:30-14:00','14:00-15:55','16:05-18:00'];
                @endphp
                @foreach($creneaux as $h)
                    <tr>
                        <td class="heure-cell">{{ $h }}</td>
                        @foreach($start->daysUntil($end) as $day)
                            <td class="seance-td">
                               @php
    $key = strtolower($day->locale('fr')->isoFormat('dddd')); // lundi (minuscule)
    $plage = $h; // "16:05-18:00" (déjà au bon format)
    $seanceGroup = $seances[$key][$plage] ?? null;
@endphp
@if($seanceGroup)
    @php 
        $seanceData = is_array($seanceGroup) ? $seanceGroup[0] : $seanceGroup->first();
        $seanceId = $seanceData['id'] ?? $seanceData->id;
    @endphp
    
    <div class="seance-card" style="position:relative;">
        {{-- Boutons Modifier/Supprimer --}}
        <div class="seance-actions">
            <a href="{{ route('seances.edit', $seanceId) }}" class="btn-action btn-edit" title="Modifier">
                <i class="bi bi-pencil-fill"></i>
            </a>
            <form action="{{ route('seances.destroy', $seanceId) }}" method="POST" onsubmit="return confirm('Supprimer cette séance ?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action btn-delete" title="Supprimer">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </form>
        </div>
        
        <div class="module-line">
            <i class="bi bi-mortarboard-fill"></i>
            <span class="module-name">{{ $seanceData['module']['intitule'] ?? $seanceData->module->intitule ?? 'N/A' }}</span>
        </div>
        <div class="salle-line">
            <i class="bi bi-door-open-fill"></i>
            <span>{{ $seanceData['salle']['nom'] ?? $seanceData->salle->nom ?? 'N/A' }}</span>
        </div>
        <div class="prof-line">
            <i class="bi bi-person-fill"></i>
            <span>{{ $seanceData['enseignant']['nom'] ?? $seanceData->enseignant->nom ?? 'N/A' }}</span>
        </div>
    </div>
    
    <style>
        .seance-actions {
            position:absolute;
            top:4px;
            right:4px;
            display:flex;
            gap:4px;
            opacity:0;
            transition:opacity .2s;
        }
        .seance-card:hover .seance-actions { opacity:1; }
        
        .btn-action {
            border:none;
            border-radius:50%;
            width:26px;
            height:26px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:12px;
            cursor:pointer;
            text-decoration:none;
            transition:transform .2s;
        }
        .btn-action:hover { transform:scale(1.1); }
        
        .btn-edit { background:rgba(0,201,255,.9); }
        .btn-delete { background:rgba(220,53,69,.9); }
    </style>
@else
    <span class="empty-cell">—</span>
@endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <style>
        /* Table style moderne */
        .emploi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
            color: var(--text);
        }

        /* Header */
        .emploi-table thead {
            background: linear-gradient(135deg, #1a3a4a 0%, #0d2535 100%);
        }

        .emploi-table th {
            padding: 16px 8px;
            text-align: center;
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .emploi-table th.heure-col {
            width: 100px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            background: rgba(0,0,0,0.2);
            text-transform: uppercase;
        }

        .day-name {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
            margin-bottom: 2px;
        }

        .day-date {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.7);
        }

        /* Body */
        .emploi-table td {
            padding: 8px;
            border: 1px solid rgba(255,255,255,0.05);
            vertical-align: top;
            height: 100px;
            background: rgba(0,0,0,0.2);
        }

        .emploi-table tbody tr:nth-child(even) td {
            background: rgba(0,0,0,0.15);
        }

        .heure-cell {
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
            text-align: center;
            vertical-align: middle !important;
            background: rgba(0,0,0,0.3) !important;
            width: 100px;
        }

        /* Cellule séance */
        .seance-td {
            position: relative;
        }

        .empty-cell {
            color: rgba(255,255,255,0.3);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        /* Carte séance */
        .seance-card {
            background: linear-gradient(135deg, rgba(0,201,255,0.15) 0%, rgba(0,201,255,0.05) 100%);
            border: 1px solid rgba(0,201,255,0.3);
            border-radius: 10px;
            padding: 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .seance-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,201,255,0.2);
        }

        .module-line {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 2px;
        }

        .module-line i {
            color: var(--accent);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .module-name {
            font-weight: 600;
            color: var(--accent);
            font-size: 0.8rem;
            line-height: 1.2;
        }

        .salle-line, .prof-line {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.9);
        }

        .salle-line i {
            color: #ffd700;
            font-size: 0.85rem;
        }

        .prof-line i {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
        }

        .filiere-badge {
            margin-top: auto;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 0.65rem;
            color: rgba(255,255,255,0.8);
            text-align: center;
            align-self: flex-start;
        }
    </style>

    {{-- Fonction JavaScript pour ajouter un créneau instantanément --}}
    <script>
        function addCreneauToTable(creneau) {
            const jour = new Date(creneau.date).toLocaleDateString('fr-FR', { weekday: 'long' });
            const plage = creneau.heure_debut + '-' + creneau.heure_fin;
            const colIndex = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'].indexOf(jour) + 1;
            const rowIndex = ['08:30-10:25','10:35-12:30','12:30-14:00','14:00-15:55','16:05-18:00'].indexOf(plage);
            
            const cell = document.querySelectorAll('.emploi-table tbody tr')[rowIndex]?.cells[colIndex];
            if (!cell) return;
            
            cell.innerHTML = `
                <div class="seance-card">
                    <div class="module-line">
                        <i class="bi bi-mortarboard-fill"></i>
                        <span class="module-name">${creneau.module.intitule}</span>
                    </div>
                    <div class="salle-line">
                        <i class="bi bi-door-open-fill"></i>
                        <span>${creneau.salle.nom}</span>
                    </div>
                    <div class="prof-line">
                        <i class="bi bi-person-fill"></i>
                        <span>${creneau.enseignant.nom}</span>
                    </div>
                    <div class="filiere-badge">${creneau.semestre} - ${creneau.filiere}</div>
                </div>
            `;
        }
    </script>

@endif