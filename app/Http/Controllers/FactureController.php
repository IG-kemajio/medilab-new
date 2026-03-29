<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Patient;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with('patient')->paginate(10);
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('factures.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_facture' => 'required|date',
            'montant_total' => 'required|numeric|min:0',
            'statut_paiement' => 'required|in:En attente,Payée,Annulée',
            'id_patient' => 'required|exists:patients,id_patient',
        ]);

        Facture::create($validated);
        return redirect()->route('factures.index')->with('success', 'Facture créée');
    }

    public function show(Facture $facture)
    {
        return view('factures.show', compact('facture'));
    }

    public function edit(Facture $facture)
    {
        $patients = Patient::all();
        return view('factures.edit', compact('facture', 'patients'));
    }

    public function update(Request $request, Facture $facture)
    {
        $validated = $request->validate([
            'date_facture' => 'required|date',
            'montant_total' => 'required|numeric|min:0',
            'statut_paiement' => 'required|in:En attente,Payée,Annulée',
            'id_patient' => 'required|exists:patients,id_patient',
        ]);

        $facture->update($validated);
        return redirect()->route('factures.index')->with('success', 'Facture mise à jour');
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée');
    }


public function generatePDF(Facture $facture)
{
    $pdf = Pdf::loadView('factures.pdf', ['facture' => $facture])
        ->setPaper('a4')
        ->setOption('margin-top', 0)
        ->setOption('margin-bottom', 0);

    return $pdf->download('facture-' . $facture->id_facture . '.pdf');
}
}
