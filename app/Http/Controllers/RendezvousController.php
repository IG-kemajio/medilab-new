<?php

namespace App\Http\Controllers;

use App\Models\Rendezvous;
use App\Models\Patient;
use App\Models\Employe;
use Illuminate\Http\Request;

class RendezvousController extends Controller
{
    public function index()
    {
        $rendezvous = Rendezvous::with(['patient', 'medecin'])->paginate(10);
        return view('rendezvous.index', compact('rendezvous'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('rendezvous.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_rdv' => 'required|date',
            'heure_rdv' => 'required',
            'statut' => 'required|in:Planifié,Confirmé,Annulé,Complété',
            'motif' => 'required',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        Rendezvous::create($validated);
        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous créé');
    }

    public function show(Rendezvous $rendezvous)
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('rendezvous.show', compact('rendezvous', 'patients', 'medecins'));
    }

    public function edit(Rendezvous $rendezvous)
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('rendezvous.edit', compact('rendezvous', 'patients', 'medecins'));
    }

    public function update(Request $request, Rendezvous $rendezvous)
    {
        $validated = $request->validate([
            'date_rdv' => 'required|date',
            'heure_rdv' => 'required',
            'statut' => 'required|in:Planifié,Confirmé,Annulé,Complété',
            'motif' => 'required',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        $rendezvous->update($validated);
        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous mis à jour');
    }

    public function destroy(Rendezvous $rendezvous)
    {
        $rendezvous->delete();
        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous supprimé');
    }
}
