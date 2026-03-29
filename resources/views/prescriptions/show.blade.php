@extends('layouts.app')
@section('title', 'Prescription')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Prescription #{{ $prescription->id_prescription }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $prescription->patient->nom }} {{ $prescription->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Médecin</label>
                <p>{{ $prescription->medecin->nom }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Médicament</label>
                <p>{{ $prescription->medicament->nom_medicament ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Date</label>
                <p>{{ $prescription->date_prescription->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Posologie</label>
            <p>{{ $prescription->posologie }}</p>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Durée</label>
                <p>{{ $prescription->duree }}</p>
            </div>
           
        </div>
    </div>
</div>
@endsection
