<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Employe;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::with(['patient', 'medecin'])->paginate(10);
        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('consultations.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_consultation' => 'required|date',
            'diagnostic' => 'required',
            'observation' => 'nullable',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        Consultation::create($validated);
        return redirect()->route('consultations.index')->with('success', 'Consultation créée');
    }

    public function show(Consultation $consultation)
    {
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('consultations.edit', compact('consultation', 'patients', 'medecins'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $validated = $request->validate([
            'date_consultation' => 'required|date',
            'diagnostic' => 'required',
            'observation' => 'nullable',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        $consultation->update($validated);
        return redirect()->route('consultations.index')->with('success', 'Consultation mise à jour');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success', 'Consultation supprimée');
    }
}
