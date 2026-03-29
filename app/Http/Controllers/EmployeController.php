<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::paginate(10);
        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        return view('employes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:employes',
            'telephone' => 'required',
            'role' => 'required|in:Admin,Médecin,Secrétaire,Pharmacien',
            'fonction' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Employe::create($validated);
        return redirect()->route('employes.index')->with('success', 'Employé créé');
    }

    public function show(Employe $employe)
    {
        return view('employes.show', compact('employe'));
    }

    public function edit(Employe $employe)
    {
        return view('employes.edit', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:employes,email,' . $employe->id_employe . ',id_employe',
            'telephone' => 'required',
            'role' => 'required|in:Admin,Médecin,Secrétaire,Pharmacien',
            'fonction' => 'required|string',
        ]);

        $employe->update($validated);
        return redirect()->route('employes.index')->with('success', 'Employé mis à jour');
    }

    public function destroy(Employe $employe)
    {
        $employe->delete();
        return redirect()->route('employes.index')->with('success', 'Employé supprimé');
    }
}
