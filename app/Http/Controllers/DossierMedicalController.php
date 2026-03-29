<?php

namespace App\Http\Controllers;

use App\Models\DossierMedical;
use App\Models\Patient;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DossierMedicalController extends Controller
{
    public function index()
    {
        $dossiers = DossierMedical::with('patient')->paginate(10);
        return view('dossiers-medicaux.index', compact('dossiers'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('dossiers-medicaux.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_creation' => 'required|date',
            'information_medical' => 'required',
            'id_patient' => 'required|exists:patients,id_patient|unique:dossiers_medicaux',
        ]);

        DossierMedical::create($validated);
        return redirect()->route('dossiers-medicaux.index')->with('success', 'Dossier créé');
    }

  public function show(DossierMedical $dossierMedical)
{
    $dossierMedical = DossierMedical::with('patient')->find($dossierMedical->id_dossier);
    return view('dossiers-medicaux.show', compact('dossierMedical'));
}

    public function edit(DossierMedical $dossierMedical)
    {
        $patients = Patient::all();
        return view('dossiers-medicaux.edit', compact('dossierMedical', 'patients'));
    }

    public function update(Request $request, DossierMedical $dossierMedical)
    {
        $validated = $request->validate([
            'date_creation' => 'required|date',
            'information_medical' => 'required',
            'id_patient' => 'required|exists:patients,id_patient',
        ]);

        $dossierMedical->update($validated);
        return redirect()->route('dossiers-medicaux.index')->with('success', 'Dossier mis à jour');
    }

    public function destroy(DossierMedical $dossierMedical)
    {
        $dossierMedical->delete();
        return redirect()->route('dossiers-medicaux.index')->with('success', 'Dossier supprimé');
    }


public function generatePDF(DossierMedical $dossierMedical)
{
    $pdf = Pdf::loadView('dossiers-medicaux.pdf', ['dossier' => $dossierMedical])
        ->setPaper('a4')
        ->setOption('margin-top', 0)
        ->setOption('margin-bottom', 0);

    return $pdf->download('dossier-' . $dossierMedical->id_dossier . '.pdf');
}
}
