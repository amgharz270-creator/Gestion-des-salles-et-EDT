<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Salle;
use App\Models\Module;
use App\Models\Enseignant;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index()
    {
        // الأحداث ديال الأسبوع
        $events = EmploiDuTemps::with(['salle','module','enseignant'])->get();
        return view('emploi.index', compact('events'));
    }

    public function create()
    {
        return view('emploi.create', [
            'salles'      => Salle::orderBy('nom')->get(),
            'modules'     => Module::orderBy('intitule')->get(),
            'enseignants' => Enseignant::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $req = $request->validate([
            'salle_id'      => 'required|exists:salles,id',
            'module_id'     => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'date'          => 'required|date|after_or_equal:today',
            'heure_debut'   => 'required|date_format:H:i|before:heure_fin',
            'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
        ]);

        // التحقق من التداخل
        $overlap = EmploiDuTemps::overlaps(
            $req['salle_id'],
            $req['date'],
            $req['heure_debut'],
            $req['heure_fin']
        )->exists();

        if ($overlap) {
            return back()->withErrors(['overlap' => 'Cette salle est déjà occupée à ce créneau.']);
        }

        EmploiDuTemps::create($req);
        return redirect()->route('emploi.index')->with('success', 'Créneau enregistré.');
    }

    public function edit(EmploiDuTemps $emploi)
    {
        return view('emploi.edit', [
            'emploi'      => $emploi,
            'salles'      => Salle::orderBy('nom')->get(),
            'modules'     => Module::orderBy('intitule')->get(),
            'enseignants' => Enseignant::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, EmploiDuTemps $emploi)
    {
        $req = $request->validate([
            'salle_id'      => 'required|exists:salles,id',
            'module_id'     => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'date'          => 'required|date|after_or_equal:today',
            'heure_debut'   => 'required|date_format:H:i|before:heure_fin',
            'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
        ]);

        // نتحقق من التداخل مع تجاهل الـ id ديالو
        $overlap = EmploiDuTemps::overlaps(
            $req['salle_id'],
            $req['date'],
            $req['heure_debut'],
            $req['heure_fin'],
            $emploi->id
        )->exists();

        if ($overlap) {
            return back()->withErrors(['overlap' => 'Conflit horaire détecté.']);
        }

        $emploi->update($req);
        return redirect()->route('emploi.index')->with('success', 'Créneau modifié.');
    }

    public function destroy(EmploiDuTemps $emploi)
    {
        $emploi->delete();
        return redirect()->route('emploi.index')->with('success', 'Créneau supprimé.');
    }
}