<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Module;
use App\Models\Salle;
use App\Models\Enseignant;
use App\Models\Semestre;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        $filiere = session('filiere', 'GI');
        $semestreNom = session('semestre', 'S1');
        
        $semestre = Semestre::where('filiere', $filiere)
                            ->where('nom', $semestreNom)
                            ->first();
        
        $modules = $semestre 
            ? $semestre->modules()->orderBy('intitule')->get()
            : collect();
            
        $salles = Salle::orderBy('nom')->get();
        $enseignants = Enseignant::orderBy('nom')->get();
        
        // Récupérer les salles disponibles si conflit précédent
        $sallesDisponibles = session('salles_disponibles', []);
        $conflitData = session('conflit_data');
        
        return view('reservations.create', compact(
            'modules', 'salles', 'enseignants', 
            'filiere', 'semestreNom', 'sallesDisponibles', 'conflitData'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ]);

        $filiere = session('filiere');
        $semestreNom = session('semestre');

        // Vérifier les conflits
        $conflit = $this->verifierConflits($validated);
        
        if ($conflit) {
            // Si conflit de salle, récupérer les salles disponibles
            if (str_contains($conflit, 'salle') || str_contains($conflit, 'Salle')) {
                $sallesDisponibles = $this->getSallesDisponibles(
                    $validated['date'],
                    $validated['heure_debut'],
                    $validated['heure_fin']
                );
                
                return back()
                    ->withInput()
                    ->with('error', $conflit)
                    ->with('salles_disponibles', $sallesDisponibles)
                    ->with('conflit_data', [
                        'date' => $validated['date'],
                        'heure_debut' => $validated['heure_debut'],
                        'heure_fin' => $validated['heure_fin']
                    ]);
            }
            
            return back()->withInput()->with('error', $conflit);
        }

        EmploiDuTemps::create($validated);

        return redirect()->route('coordinateur-info.semestre', [
            $filiere, 
            $semestreNom
        ])->with('success', 'Créneau ajouté à l\'emploi du temps.');
    }

    /**
     * Récupère les salles disponibles à un créneau donné
     */
    private function getSallesDisponibles($date, $heureDebut, $heureFin)
    {
        // Toutes les salles occupées à ce créneau
        $sallesOccupees = EmploiDuTemps::where('date', $date)
            ->where(function($q) use ($heureDebut, $heureFin) {
                $q->where('heure_debut', '<', $heureFin)
                  ->where('heure_fin', '>', $heureDebut);
            })
            ->pluck('salle_id')
            ->toArray();

        // Salles disponibles = toutes les salles sauf celles occupées
        return Salle::whereNotIn('id', $sallesOccupees)
            ->orderBy('nom')
            ->get();
    }

    private function verifierConflits($data)
    {
        // Professeur occupé ?
        $profOccupe = EmploiDuTemps::where('date', $data['date'])
            ->where('enseignant_id', $data['enseignant_id'])
            ->where(function($q) use ($data) {
                $q->where('heure_debut', '<', $data['heure_fin'])
                  ->where('heure_fin', '>', $data['heure_debut']);
            })
            ->first();

        if ($profOccupe) {
            $module = Module::find($profOccupe->module_id);
            return 'Le professeur est déjà occupé à ce créneau ('
                . $profOccupe->heure_debut . '-' . $profOccupe->heure_fin 
                . ' - ' . ($module->intitule ?? 'Module inconnu') . ')';
        }

        // Salle occupée ?
        $salleOccupee = EmploiDuTemps::where('date', $data['date'])
            ->where('salle_id', $data['salle_id'])
            ->where(function($q) use ($data) {
                $q->where('heure_debut', '<', $data['heure_fin'])
                  ->where('heure_fin', '>', $data['heure_debut']);
            })
            ->first();

        if ($salleOccupee) {
            $module = Module::find($salleOccupee->module_id);
            return 'La salle est déjà occupée à ce créneau ('
                . $salleOccupee->heure_debut . '-' . $salleOccupee->heure_fin 
                . ' - ' . ($module->intitule ?? 'Module inconnu') . ')';
        }

        return null;
    }
}