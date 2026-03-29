<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Employe;
use App\Models\Medicament;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with(['patient', 'medecin', 'medicament'])->paginate(10);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        $medicaments = Medicament::all();
        return view('prescriptions.create', compact('patients', 'medecins', 'medicaments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_prescription' => 'required|date',
            'posologie' => 'required',
            'duree' => 'required',

            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
            'id_medicament' => 'required|exists:medicaments,id_medicament',
        ]);

        Prescription::create($validated);
        return redirect()->route('prescriptions.index')->with('success', 'Prescription créée');
    }

    public function show(Prescription $prescription)
    {
        return view('prescriptions.show', compact('prescription'));
    }

    public function edit(Prescription $prescription)
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        $medicaments = Medicament::all();
        return view('prescriptions.edit', compact('prescription', 'patients', 'medecins', 'medicaments'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'date_prescription' => 'required|date',
            'posologie' => 'required',
            'duree' => 'required',
            
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
            'id_medicament' => 'required|exists:medicaments,id_medicament',
        ]);

        $prescription->update($validated);
        return redirect()->route('prescriptions.index')->with('success', 'Prescription mise à jour');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('prescriptions.index')->with('success', 'Prescription supprimée');
    }
}
