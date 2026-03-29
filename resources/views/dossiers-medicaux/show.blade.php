@extends('layouts.app')
@section('title', 'Dossier Médical')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dossier de {{ $dossierMedical->patient->nom }} {{ $dossierMedical->patient->prenom }}</h2>
    <div class="gap-2 d-flex">
<a href="{{ route('dossiers-medicaux.pdf', $dossierMedical) }}" class="btn btn-danger" target="_blank">
    <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
</a>
        <a href="{{ route('dossiers-medicaux.edit', $dossierMedical) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('dossiers-medicaux.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $dossierMedical->patient->nom }} {{ $dossierMedical->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Date de Création</label>
                <p>{{ $dossierMedical->date_creation->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Information Médicale</label>
            <p>{{ $dossierMedical->information_medical }}</p>
        </div>
    </div>
</div>
@endsection
