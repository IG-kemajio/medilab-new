<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Medicament;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('medicament')->paginate(10);
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $medicaments = Medicament::all();
        return view('stocks.create', compact('medicaments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quantite' => 'required|integer',
            'date_expiration' => 'required|date',
            'id_medicament' => 'required|exists:medicaments,id_medicament',
        ]);

        Stock::create($validated);
        return redirect()->route('stocks.index')->with('success', 'Stock créé');
    }

    public function show(Stock $stock)
    {
        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        $medicaments = Medicament::all();
        return view('stocks.edit', compact('stock', 'medicaments'));
    }

    public function update(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'quantite' => 'required|integer',
            'date_expiration' => 'required|date',
            'id_medicament' => 'required|exists:medicaments,id_medicament',
        ]);

        $stock->update($validated);
        return redirect()->route('stocks.index')->with('success', 'Stock mis à jour');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stocks.index')->with('success', 'Stock supprimé');
    }
}
