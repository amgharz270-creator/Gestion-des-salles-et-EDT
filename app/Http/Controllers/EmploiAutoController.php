<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Module;
use App\Models\Salle;
use App\Models\Enseignant;
use App\Models\Semestre;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmploiAutoController extends Controller
{
    public function generer($filiere, $semestre, Request $request)
    {
        $sem = Semestre::where('filiere', $filiere)
                       ->where('nom', $semestre)
                       ->firstOrFail();

        // 1. Récupérer les modules (SANS with('enseignant'))
        $modules = $sem->modules()->get();
        $salles = Salle::all();
        $creneaux = [
            '08:30-10:25',
            '10:35-12:30',
            '12:30-14:00',
            '14:00-15:55',
            '16:05-18:00'
        ];
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        
        $dateDebut = now()->startOfWeek(Carbon::MONDAY);

        // 2. Vider l'ancien emploi du temps de ce semestre
        EmploiDuTemps::whereHas('module', fn($q) => $q->where('semestre_id', $sem->id))
            ->whereBetween('date', [$dateDebut->format('Y-m-d'), $dateDebut->copy()->addDays(5)->format('Y-m-d')])
            ->delete();

        $emploiGenere = [];
        $conflits = [];

        foreach ($modules as $module) {
            // Trouver l'enseignant à partir du champ 'prof' du module
            $enseignant = null;
            if (!empty($module->prof)) {
                // Extraire le nom de famille (premier mot)
                $nomProf = explode(' ', $module->prof)[0];
                $enseignant = Enseignant::where('nom', 'like', '%' . $nomProf . '%')->first();
            }
            
            if (!$enseignant) {
                $enseignant = Enseignant::inRandomOrder()->first();
            }

            $heuresRestantes = $module->volume_horaire;
            $seancesCreees = 0;
            $maxSeances = ceil($heuresRestantes / 2); // Nombre de séances nécessaires

            while ($heuresRestantes > 0 && $seancesCreees < $maxSeances) {
                $seancesCreees++;
                
                $jourIndex = array_rand($jours);
                $jour = $jours[$jourIndex];
                $creneau = $creneaux[array_rand($creneaux)];
                [$heureDebut, $heureFin] = explode('-', $creneau);
                $date = $dateDebut->copy()->addDays($jourIndex)->format('Y-m-d');

                // ⬅️ VÉRIFICATION AMÉLIORÉE DES CONFLITS
                $conflit = $this->verifierConflitsComplet(
                    $date,
                    $heureDebut,
                    $heureFin,
                    $enseignant->id,
                    null, // salle_id pas encore choisi
                    $emploiGenere
                );

                if ($conflit) {
                    // Essayer un autre créneau
                    $tentatives = 0;
                    $trouve = false;
                    
                    while ($tentatives < 20 && !$trouve) {
                        $tentatives++;
                        $jourIndex = array_rand($jours);
                        $jour = $jours[$jourIndex];
                        $creneau = $creneaux[array_rand($creneaux)];
                        [$heureDebut, $heureFin] = explode('-', $creneau);
                        $date = $dateDebut->copy()->addDays($jourIndex)->format('Y-m-d');
                        
                        $conflit = $this->verifierConflitsComplet(
                            $date,
                            $heureDebut,
                            $heureFin,
                            $enseignant->id,
                            null,
                            $emploiGenere
                        );
                        
                        if (!$conflit) {
                            $trouve = true;
                            break;
                        }
                    }
                    
                    if (!$trouve) {
                        $conflits[] = [
                            'module' => $module->intitule, 
                            'raison' => 'Aucun créneau disponible pour ' . $enseignant->nom
                        ];
                        break; // Passer au module suivant
                    }
                }

                // Trouver une salle disponible
                $salle = $this->trouverSalleDisponible(
                    $date,
                    $heureDebut,
                    $heureFin,
                    $salles,
                    $module->type_salle ?? 'cours',
                    $emploiGenere
                );

                if (!$salle) {
                    $conflits[] = [
                        'module' => $module->intitule, 
                        'raison' => 'Aucune salle disponible'
                    ];
                    break;
                }

                // Vérifier une dernière fois que le prof n'est pas occupé
                $conflitFinal = $this->verifierConflitsComplet(
                    $date,
                    $heureDebut,
                    $heureFin,
                    $enseignant->id,
                    $salle->id,
                    $emploiGenere
                );

                if ($conflitFinal) {
                    continue; // Réessayer
                }

                // Créer l'entrée
                EmploiDuTemps::create([
                    'salle_id' => $salle->id,
                    'module_id' => $module->id,
                    'enseignant_id' => $enseignant->id,
                    'date' => $date,
                    'heure_debut' => $heureDebut,
                    'heure_fin' => $heureFin,
                ]);

                $emploiGenere[] = [
                    'date' => $date,
                    'heure_debut' => $heureDebut,
                    'heure_fin' => $heureFin,
                    'salle_id' => $salle->id,
                    'enseignant_id' => $enseignant->id,
                ];

                $heuresRestantes -= 2;
            }
        }

        $conflitsUniques = collect($conflits)->groupBy('module')->map(fn($items) => $items->pluck('raison')->unique()->values());

        return redirect()->route('coordinateur-info.semestre', [$filiere, $semestre])
            ->with('success', 'Emploi du temps généré automatiquement !')
            ->with('conflits', $conflitsUniques->isNotEmpty() ? $conflitsUniques : null);
    }

    /**
     * Vérifie les conflits de manière complète (prof + salle)
     */
    private function verifierConflitsComplet($date, $heureDebut, $heureFin, $enseignantId, $salleId, $emploiGenere)
    {
        // 1. Vérifier dans les nouvelles entrées (en mémoire)
        foreach ($emploiGenere as $entry) {
            // Même jour et chevauchement horaire
            if ($entry['date'] === $date && 
                $this->chevauchement($entry['heure_debut'], $entry['heure_fin'], $heureDebut, $heureFin)) {
                
                // Conflit avec le même prof
                if ($entry['enseignant_id'] == $enseignantId) {
                    return 'Professeur ' . $enseignantId . ' déjà occupé';
                }
                
                // Conflit avec la même salle
                if ($salleId && $entry['salle_id'] == $salleId) {
                    return 'Salle déjà occupée';
                }
            }
        }

        // 2. Vérifier en base de données - PROFESSEUR
        $profOccupe = EmploiDuTemps::where('date', $date)
            ->where('enseignant_id', $enseignantId)
            ->where(function($q) use ($heureDebut, $heureFin) {
                $q->where('heure_debut', '<', $heureFin)
                  ->where('heure_fin', '>', $heureDebut);
            })
            ->exists();

        if ($profOccupe) {
            return 'Professeur déjà occupé (en base)';
        }

        // 3. Vérifier en base de données - SALLE (si spécifiée)
        if ($salleId) {
            $salleOccupee = EmploiDuTemps::where('date', $date)
                ->where('salle_id', $salleId)
                ->where(function($q) use ($heureDebut, $heureFin) {
                    $q->where('heure_debut', '<', $heureFin)
                      ->where('heure_fin', '>', $heureDebut);
                })
                ->exists();

            if ($salleOccupee) {
                return 'Salle déjà occupée (en base)';
            }
        }

        return null;
    }

    private function trouverSalleDisponible($date, $heureDebut, $heureFin, $salles, $typePrefere, $emploiGenere)
    {
        $sallesFiltrees = $salles->where('type', $typePrefere);
        if ($sallesFiltrees->isEmpty()) $sallesFiltrees = $salles;

        foreach ($sallesFiltrees->shuffle() as $salle) {
            // Vérifier dans les nouvelles entrées
            $occupee = false;
            foreach ($emploiGenere as $entry) {
                if ($entry['date'] === $date && 
                    $entry['salle_id'] === $salle->id &&
                    $this->chevauchement($entry['heure_debut'], $entry['heure_fin'], $heureDebut, $heureFin)) {
                    $occupee = true;
                    break;
                }
            }
            if ($occupee) continue;

            // Vérifier en base de données
            $existe = EmploiDuTemps::where('date', $date)
                ->where('salle_id', $salle->id)
                ->where(function($q) use ($heureDebut, $heureFin) {
                    $q->where('heure_debut', '<', $heureFin)
                      ->where('heure_fin', '>', $heureDebut);
                })
                ->exists();

            if (!$existe) return $salle;
        }
        return null;
    }

    private function chevauchement($d1, $f1, $d2, $f2)
    {
        return ($d1 < $f2 && $f1 > $d2);
    }
}