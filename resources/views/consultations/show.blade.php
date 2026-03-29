@extends('layouts.app')
@section('title', 'Consultation')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Consultation #{{ $consultation->id_consultation }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $consultation->patient->nom }} {{ $consultation->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Médecin</label>
                <p>{{ $consultation->medecin->nom }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Date</label>
                <p>{{ $consultation->date_consultation->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Diagnostic</label>
            <p>{{ $consultation->diagnostic }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Observation</label>
            <p>{{ $consultation->observation ?? 'Aucune observation' }}</p>
        </div>
    </div>
</div>
@endsection
