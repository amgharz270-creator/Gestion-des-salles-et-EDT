<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Module;
use App\Models\Salle;
use App\Models\Enseignant;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function edit(EmploiDuTemps $seance)
    {
        $modules = Module::orderBy('intitule')->get();
        $salles = Salle::orderBy('nom')->get();
        $enseignants = Enseignant::orderBy('nom')->get();
        
        return view('seances.edit', compact('seance', 'modules', 'salles', 'enseignants'));
    }

    public function update(Request $request, EmploiDuTemps $seance)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'salle_id' => 'required|exists:salles,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ]);

        // Vérifier les conflits (en excluant la séance actuelle)
        $conflit = $this->verifierConflits($validated, $seance->id);
        if ($conflit) {
            return back()->withInput()->with('error', $conflit);
        }

        $seance->update($validated);

        return redirect()->route('coordinateur-info.semestre', [
            session('filiere'), 
            session('semestre')
        ])->with('success', 'Séance modifiée avec succès !');
    }

    public function destroy(EmploiDuTemps $seance)
    {
        $seance->delete();
        
        return redirect()->route('coordinateur-info.semestre', [
            session('filiere'), 
            session('semestre')
        ])->with('success', 'Séance supprimée avec succès !');
    }

    private function verifierConflits($data, $excludeId = null)
    {
        // Vérifier conflit salle
        $querySalle = EmploiDuTemps::where('date', $data['date'])
            ->where('salle_id', $data['salle_id'])
            ->where(function($q) use ($data) {
                $q->whereBetween('heure_debut', [$data['heure_debut'], $data['heure_fin']])
                  ->orWhereBetween('heure_fin', [$data['heure_debut'], $data['heure_fin']])
                  ->orWhere(function($q) use ($data) {
                      $q->where('heure_debut', '<=', $data['heure_debut'])
                        ->where('heure_fin', '>=', $data['heure_fin']);
                  });
            });

        if ($excludeId) $querySalle->where('id', '!=', $excludeId);
        
        if ($querySalle->exists()) {
            return 'La salle est déjà occupée à ce créneau.';
        }

        // Vérifier conflit professeur
        $queryProf = EmploiDuTemps::where('date', $data['date'])
            ->where('enseignant_id', $data['enseignant_id'])
            ->where(function($q) use ($data) {
                $q->whereBetween('heure_debut', [$data['heure_debut'], $data['heure_fin']])
                  ->orWhereBetween('heure_fin', [$data['heure_debut'], $data['heure_fin']]);
            });

        if ($excludeId) $queryProf->where('id', '!=', $excludeId);
        
        if ($queryProf->exists()) {
            return 'Le professeur est déjà occupé à ce créneau.';
        }

        return null;
    }
}