@extends('layouts.app')
@section('title', 'Stock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stock #{{ $stock->id_stock }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label fw-bold">Médicament</label>
            <p>{{ $stock->medicament->nom_medicament }}</p>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Quantité</label>
                <p>{{ $stock->quantite }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Date Expiration</label>
                <p>{{ $stock->date_expiration->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
