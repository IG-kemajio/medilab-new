<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_identification' => 'required|unique:patients',
            'nom' => 'required',
            'prenom' => 'required',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:Homme,Femme',
            'telephone' => 'required',
            'adresse' => 'required',
            'email' => 'required|email|unique:patients',
        ]);

        Patient::create($validated);
        return redirect()->route('patients.index')->with('success', 'Patient créé avec succès');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'numero_identification' => 'required|unique:patients,numero_identification,'.$patient->id_patient.',id_patient',
            'nom' => 'required',
            'prenom' => 'required',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:Homme,Femme',
            'telephone' => 'required',
            'adresse' => 'required',
            'email' => 'required|email|unique:patients,email,'.$patient->id_patient.',id_patient',
        ]);

        $patient->update($validated);
        return redirect()->route('patients.index')->with('success', 'Patient mis à jour');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient supprimé');
    }
}
