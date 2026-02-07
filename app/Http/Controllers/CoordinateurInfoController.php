<?php

namespace App\Http\Controllers;

use App\Models\Semestre;
use App\Models\User;
use App\Models\Salle;
use App\Models\EmploiDuTemps;  // ⬅️ AJOUTER CECI
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CoordinateurInfoController extends Controller
{
    public function index()
    {
        // 1) Liste des profs
        $profs = User::whereIn('name', [
            'M.Toumi','M.Baddi','M.Cherkaoui','Mme.Zouitine','M.Saidi',
            'M.Zouani','M.El Aroussi','Mme.El Rhoubari','M.Mabrouk','M.El Ogri',
            'M.Bahraoui','Mme Boutabia','M.Zaiker','M.Ouhssou'
        ])->orWhereIn('email', function($q){
            $q->selectRaw("CONCAT(REPLACE(name,' ',''),'@estsb.ac.ma')")
              ->from('users');
        })->get();

        // 2) Stats
        $stats = [
            'totalSemestres' => Semestre::count(),
            'totalModules'   => \App\Models\Module::count(),
            'totalProfs'     => $profs->count(),
        ];

        return view('dashboard.coordinateur-info', compact('profs','stats'));
    }

    public function filiere($filiere)
    {
        $semestres = Semestre::where('filiere', $filiere)->orderBy('nom')->get();
        return view('coordinateur-info.filiere', compact('filiere', 'semestres'));
    }

    public function semestre($filiere, $semestre, Request $request)
    {
        session(['filiere' => $filiere, 'semestre' => $semestre]);
        
        $sem = Semestre::where('filiere', $filiere)
                       ->where('nom', $semestre)
                       ->firstOrFail();

        $modules = $sem->modules()->orderBy('intitule')->get();

        $week = (int) $request->input('week', 0);
        $start = now()->addWeeks($week)->startOfWeek(Carbon::MONDAY);
        $end   = now()->addWeeks($week)->endOfWeek(Carbon::SATURDAY);

        // ⬅️ RÉCUPÉRER LES SALLES AVEC LEUR STATUT
        $salles = Salle::all();
        $dateAujourdhui = now()->format('Y-m-d');
        
        // Vérifier quelles salles sont occupées aujourd'hui
        foreach ($salles as $salle) {
            $salle->est_occupee = EmploiDuTemps::where('salle_id', $salle->id)
                ->where('date', $dateAujourdhui)
                ->exists();
        }

        $events = collect();
        $seances = collect();

        if ($request->tab === 'emploi') {
            $events = EmploiDuTemps::with(['salle', 'module', 'enseignant'])
                ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->whereHas('module', fn($q) => $q->where('semestre_id', $sem->id))
                ->get();

            $seances = $events->groupBy([
                fn ($e) => strtolower(Carbon::parse($e->date)->locale('fr')->isoFormat('dddd')),
                fn ($e) => substr($e->heure_debut, 0, 5) . '-' . substr($e->heure_fin, 0, 5)
            ]);
        }

        return view('coordinateur-info.semestre', compact(
            'filiere',
            'semestre',
            'modules',
            'events',
            'seances',
            'start',
            'end',
            'week',
            'salles'  // ⬅️ PASSER LES SALLES
        ));
    }
}