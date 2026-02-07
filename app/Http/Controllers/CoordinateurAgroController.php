<?php

namespace App\Http\Controllers;

use App\Models\Semestre;
use App\Models\User;
use App\Models\EmploiDuTemps;  // ⬅️ AJOUTER CECI
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CoordinateurAgroController extends Controller
{
    public function index()
    {
        // 1) Liste des profs
        $profs = User::whereIn('name', [
            'M.El Ogri','Mme.Hekss','Mme.Armou','M.Bahraoui','Mme.Benmessaoud','M.Bessbousse','Mme.Zhouri','Mme.Zouitine','Mme.Aylaj',
            'Mme Boutabia','M.Zaiker','M.Ouhassou','M.Belhaj','M.El Omari','Mme.Zaakour','M.Taaifi','Mme.Bakkali'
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

        return view('dashboard.coordinateur-agro', compact('profs','stats'));
    }

    public function filiere($filiere)
    {
        $semestres = Semestre::where('filiere', $filiere)->orderBy('nom')->get();
        return view('coordinateur-agro.filiere', compact('filiere', 'semestres'));
    }

    public function semestre($filiere, $semestre, Request $request)
    {
        session(['filiere' => $filiere, 'semestre' => $semestre]);
        
        // 1. جلب الـ semestre الحالي
        $sem = Semestre::where('filiere', $filiere)
                       ->where('nom', $semestre)
                       ->firstOrFail();

        // 2. جلب الموديلات التابعة لهاد الـ semestre
        $modules = $sem->modules()->orderBy('intitule')->get();

        // 3. تحديد الأسبوع المطلوب
        $week = (int) $request->input('week', 0);
        $start = now()->addWeeks($week)->startOfWeek(Carbon::MONDAY);
        $end   = now()->addWeeks($week)->endOfWeek(Carbon::SATURDAY);

        // 4. جلب الإمباريات الخاصة بهاد الأسبوع وهاد الـ semestre
        $events = collect();
        $seances = collect();

        if ($request->tab === 'emploi') {
            // ⬅️ UTILISER EmploiDuTemps (PAS Reservation)
            $events = EmploiDuTemps::with(['salle', 'module', 'enseignant'])
                ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->whereHas('module', fn($q) => $q->where('semestre_id', $sem->id))
                ->get();

            // تجميع الإمباريات حسب اليوم + الساعة
            $seances = $events->groupBy([
    fn ($e) => strtolower(Carbon::parse($e->date)->locale('fr')->isoFormat('dddd')), // lundi (minuscule)
    fn ($e) => substr($e->heure_debut, 0, 5) . '-' . substr($e->heure_fin, 0, 5) // 16:05-18:00 (sans secondes)
]);
        }

        // 5. رجوع الـ view
        return view('coordinateur-agro.semestre', compact(
            'filiere',
            'semestre',
            'modules',
            'events',
            'seances',
            'start',
            'end',
            'week'
        ));
    }
}
 
