<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalleController extends Controller
{
   public function index(Request $request)
{
    $salles = Salle::all();
    $dateAujourdhui = now()->format('Y-m-d');
    $heureActuelle = now()->format('H:i:s');
    
    foreach ($salles as $salle) {
        // Vérifier si une séance est en cours MAINTENANT
        $salle->est_occupee = EmploiDuTemps::where('salle_id', $salle->id)
            ->where('date', $dateAujourdhui)
            ->whereTime('heure_debut', '<=', $heureActuelle)
            ->whereTime('heure_fin', '>=', $heureActuelle)
            ->exists();
    }

    return view('salles.index', compact('salles'));
}

    // ... vos autres méthodes restent inchangées ...
    
    public function create()
    {
        return view('salles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:50',
            'capacite' => 'required|integer|min:1',
            'type' => 'required|in:cours,td,tp,amphi',
        ]);
        Salle::create($request->all());
        return redirect()->route('salles.index')->with('success','Salle ajoutée.');
    }

    public function edit(Salle $salle)
    {
        return view('salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:50',
            'capacite' => 'required|integer|min:1',
            'type' => 'required|in:cours,td,tp,amphi',
        ]);
        $salle->update($request->all());
        return redirect()->route('salles.index')->with('success','Salle modifiée.');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('salles.index')->with('success','Salle supprimée.');
    }
}