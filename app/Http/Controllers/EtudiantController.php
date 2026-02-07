<?php
namespace App\Http\Controllers;

use App\Models\Semestre;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class EtudiantController extends Controller
{
    /* ---------- 1) عرض الـ emploi ---------- */
    public function emploi($filiere, $semestre)
{
    $sem = Semestre::where('filiere', $filiere)
                   ->where('nom', $semestre)
                   ->firstOrFail();

    // نجيبو الأسبوع اللي طلبه المستخدم (0 = الحالي)
    $weekOffset = (int) request('week', 0);
    $startOfWeek = now()->addWeeks($weekOffset)->startOfWeek(); // lundi 00:00

    // نجيبو السّيّانات ديال هاد الأسبوع
    $seances = EmploiDuTemps::with(['salle', 'module', 'enseignant'])
        ->whereHas('module', fn($q) => $q->where('semestre_id', $sem->id))
        ->whereBetween('date', [$startOfWeek, $startOfWeek->copy()->addDays(5)]) // lun…sam
        ->get();

    // نبنيو الـ plan [jour][heure]
    $plan = [];
    foreach ($seances as $sc) {
        $jour  = $sc->jour; // 1…6
        $heure = Carbon::parse($sc->heure_debut)->format('H:i');
        $plan[$jour][$heure] = $sc;
    }

    // نبنيو $weekMap (lun. 26/1 …) على أساس الأسبوع المطلوب
    $weekMap = [];
    for ($i = 1; $i <= 6; $i++) {
        $weekMap[$i] = $startOfWeek->copy()->addDays($i - 1);
    }

    // نمرّرو كل المتغيّرات
    return view('etudiant.emploi', compact('filiere', 'semestre', 'plan', 'weekMap', 'weekOffset', 'seances'));
}

    /* ---------- 2) تيليچارج PDF / CSV ---------- */
    public function download($filiere, $semestre, $format)
    {
        $sem = Semestre::where('filiere', $filiere)
                       ->where('nom', $semestre)
                       ->firstOrFail();

        $seances = EmploiDuTemps::with(['salle', 'module', 'enseignant'])
            ->whereHas('module', fn($q) => $q->where('semestre_id', $sem->id))
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        /* ---------- PDF ---------- */
        if ($format === 'pdf') {
            $pdf = Pdf::loadView('pdf.emploi-etudiant', compact('seances', 'filiere', 'semestre'));
            return $pdf->download("emploi-{$filiere}-{$semestre}.pdf");
        }

        /* ---------- CSV ---------- */
        if ($format === 'excel') {
            // بناء الـ plan يدوياً
            $plan = [];
            foreach ($seances as $sc) {
                $jour  = Carbon::parse($sc->date)->format('N');
                $heure = Carbon::parse($sc->heure_debut)->format('H:i');
                $plan[$jour][$heure] = $sc;
            }

            header('Content-Type: text/csv; charset=UTF-8');
            header("Content-Disposition: attachment;filename=emploi_{$filiere}_{$semestre}.csv");
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Heure', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']);

            $slots = [
                '08:30' => '08:30-10:25',
                '10:35' => '10:35-12:30',
                '14:00' => '14:00-15:55',
                '16:05' => '16:05-18:00'
            ];

            foreach ($slots as $debut => $plage) {
                $row = [$plage];
                foreach (range(1, 6) as $num) {
                    $sc = $plan[$num][$debut] ?? null;
                    $row[] = $sc ? $sc->module->intitule . ' | ' . $sc->salle->nom : '–';
                }
                fputcsv($output, $row);
            }
            fclose($output);
            exit;
        }

        abort(404);
    }
}