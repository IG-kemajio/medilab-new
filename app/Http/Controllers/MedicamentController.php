<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use Illuminate\Http\Request;

class MedicamentController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::paginate(10);
        return view('medicaments.index', compact('medicaments'));
    }

    public function create()
    {
        return view('medicaments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_medicament' => 'required',
            'description' => 'required',
            'prix' => 'required|numeric|min:0',
        ]);

        Medicament::create($validated);
        return redirect()->route('medicaments.index')->with('success', 'Médicament créé');
    }

    public function show(Medicament $medicament)
    {
        return view('medicaments.show', compact('medicament'));
    }

    public function edit(Medicament $medicament)
    {
        return view('medicaments.edit', compact('medicament'));
    }

    public function update(Request $request, Medicament $medicament)
    {
        $validated = $request->validate([
            'nom_medicament' => 'required',
            'description' => 'required',
            'prix' => 'required|numeric|min:0',
        ]);

        $medicament->update($validated);
        return redirect()->route('medicaments.index')->with('success', 'Médicament mis à jour');
    }

    public function destroy(Medicament $medicament)
    {
        $medicament->delete();
        return redirect()->route('medicaments.index')->with('success', 'Médicament supprimé');
    }
}
