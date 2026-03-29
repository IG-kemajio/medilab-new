@extends('layouts.app')
@section('title', 'Factures')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Factures</h2>
    <a href="{{ route('factures.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvelle Facture
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $facture)
                    <tr>
                        <td>{{ $facture->patient->nom }}</td>
                        <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                        <td>{{ number_format($facture->montant_total, 2, ',', ' ') }} FCFA</td>
                        <td>
                            <span class="badge bg-{{ $facture->statut_paiement == 'Payée' ? 'success' : ($facture->statut_paiement == 'Annulée' ? 'danger' : 'warning') }}">
                                {{ $facture->statut_paiement }}
                            </span>
                        </td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('factures.show', $facture->id_facture)"
                                :editRoute="route('factures.edit', $facture->id_facture)"
                                :deleteRoute="route('factures.destroy', $facture->id_facture)"
                                model="facture"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Aucune facture</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $factures->links() }}</div>

@endsection
