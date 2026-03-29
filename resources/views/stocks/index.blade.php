@extends('layouts.app')
@section('title', 'Stocks')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stocks</h2>
    <a href="{{ route('stocks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouveau Stock
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Médicament</th>
                    <th>Quantité</th>
                    <th>Date Expiration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stocks as $stock)
                    <tr>
                        <td>{{ $stock->medicament->nom_medicament }}</td>
                        <td>{{ $stock->quantite }}</td>
                        <td>{{ $stock->date_expiration->format('d/m/Y') }}</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('stocks.show', $stock->id_stock)"
                                :editRoute="route('stocks.edit', $stock->id_stock)"
                                :deleteRoute="route('stocks.destroy', $stock->id_stock)"
                                model="stock"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Aucun stock</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $stocks->links() }}</div>

@endsection
