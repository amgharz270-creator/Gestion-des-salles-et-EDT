<?php
namespace App\Http\Controllers;
use App\Models\Enseignant;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // pour PDF
use Carbon\Carbon;

class EnseignantDashboardController extends Controller
{
    public function index()
    {
        $enseignants = Enseignant::orderBy('nom')->get();
        return view('dashboard.enseignant', compact('enseignants'));
    }

    public function emploi(Enseignant $enseignant)
    {
        $seances = EmploiDuTemps::with(['salle', 'module'])
            ->where('enseignant_id', $enseignant->id)
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        return view('enseignant.emploi', compact('enseignant', 'seances'));
    }
    public function download(Enseignant $enseignant, string $format)
{
    // 1) نجيبو السّيّانات
    $seances = EmploiDuTemps::with(['salle', 'module','module.semestre'])
        ->where('enseignant_id', $enseignant->id)
        ->orderBy('date')
        ->orderBy('heure_debut')
        ->get();

    // 2) نبنيو الـ plan [jour][heure]
    $plan = [];
    foreach ($seances as $sc) {
        $jour  = \Carbon\Carbon::parse($sc->date)->format('N');   // 1…6
        $heure = \Carbon\Carbon::parse($sc->heure_debut)->format('H:i'); // 08:30
        $plan[$jour][$heure] = $sc;
    }

    if ($format === 'pdf') {
        $pdf = Pdf::loadView('pdf.emploi_enseignant', [
            'enseignant' => $enseignant,
            'plan'       => $plan,
            'filiere'    => $filiere ?? '-',
             'semestre'   => $semestre ?? '-'  
        ]);
        return $pdf->download("emploi-{$enseignant->nom}-{$enseignant->prenom}.pdf");
    }

    if ($format === 'excel') {
    // Export CSV pur (aucune librairie, aucune extension)
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment;filename="emploi_' . $enseignant->nom . '.csv"');

    $output = fopen('php://output', 'w');

    // En-têtes
    fputcsv($output, ['Heure', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']);

    // Créneaux fixes
    $slots = [
        '08:30' => '08:30-10:25',
        '10:35' => '10:35-12:30',
        '14:00' => '14:00-15:55',
        '16:05' => '16:05-18:00'
    ];

    // Contenu cellule par cellule
    foreach ($slots as $debut => $plage) {
        $row = [$plage];
        foreach (range(1, 6) as $num) {
            $sc = $plan[$num][$debut] ?? null;
            $cell = $sc
                ? $sc->module->intitule . ' | ' . $sc->salle->nom
                : '–';
            $row[] = $cell;
        }
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}

    abort(404);
}
}