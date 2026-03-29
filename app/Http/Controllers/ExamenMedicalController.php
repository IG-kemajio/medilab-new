<?php

namespace App\Http\Controllers;

use App\Models\ExamenMedical;
use App\Models\Patient;
use App\Models\Employe;
use Illuminate\Http\Request;

class ExamenMedicalController extends Controller
{
    public function index()
    {
        $examens = ExamenMedical::with(['patient', 'medecin'])->paginate(10);
        return view('examens-medicaux.index', compact('examens'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('examens-medicaux.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_examen' => 'required',
            'resultat' => 'required',
            'date_examen' => 'required|date',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        ExamenMedical::create($validated);
        return redirect()->route('examens-medicaux.index')->with('success', 'Examen créé');
    }

    public function show(ExamenMedical $examenMedical)
    {
        return view('examens-medicaux.show', compact('examenMedical'));
    }

    public function edit(ExamenMedical $examenMedical)
    {
        $patients = Patient::all();
        $medecins = Employe::where('role', 'Médecin')->get();
        return view('examens-medicaux.edit', compact('examenMedical', 'patients', 'medecins'));
    }

    public function update(Request $request, ExamenMedical $examenMedical)
    {
        $validated = $request->validate([
            'nom_examen' => 'required',
            'resultat' => 'required',
            'date_examen' => 'required|date',
            'id_patient' => 'required|exists:patients,id_patient',
            'id_medecin' => 'required|exists:employes,id_employe',
        ]);

        $examenMedical->update($validated);
        return redirect()->route('examens-medicaux.index')->with('success', 'Examen mis à jour');
    }

    public function destroy(ExamenMedical $examenMedical)
    {
        $examenMedical->delete();
        return redirect()->route('examens-medicaux.index')->with('success', 'Examen supprimé');
    }
}
