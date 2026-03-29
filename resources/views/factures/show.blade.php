
@extends('layouts.app')
@section('title', 'Facture')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Facture #{{ $facture->id_facture }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('factures.pdf', $facture) }}" class="btn btn-danger" target="_blank">
    <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
</a>
        <a href="{{ route('factures.edit', $facture) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('factures.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $facture->patient->nom }} {{ $facture->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Date</label>
                <p>{{ $facture->date_facture->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Montant Total</label>
                <p>{{ number_format($facture->montant_total, ) }} FCFA</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Statut</label>
                <p>
                    <span class="badge bg-{{ $facture->statut_paiement == 'Payée' ? 'success' : ($facture->statut_paiement == 'Annulée' ? 'danger' : 'warning') }}">
                        {{ $facture->statut_paiement }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
