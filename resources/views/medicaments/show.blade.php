@extends('layouts.app')
@section('title', 'Médicament')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $medicament->nom_medicament }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('medicaments.edit', $medicament) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('medicaments.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <p>{{ $medicament->description }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Prix</label>
            <p>{{ number_format($medicament->prix, ) }} FCFA</p>
        </div>
    </div>
</div>
@endsection
