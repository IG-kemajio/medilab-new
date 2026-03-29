
@extends('layouts.app')
@section('title', 'Examen')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $examenMedical->nom_examen }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('examens-medicaux.edit', $examenMedical) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('examens-medicaux.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $examenMedical->patient->nom }} {{ $examenMedical->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Médecin</label>
                <p>{{ $examenMedical->medecin->nom }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Date</label>
                <p>{{ $examenMedical->date_examen->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Résultat</label>
            <p>{{ $examenMedical->resultat }}</p>
        </div>
    </div>
</div>
@endsection
