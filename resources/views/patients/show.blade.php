@extends('layouts.app')
@section('title', $patient->nom . ' ' . $patient->prenom)
@section('content')

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>{{ $patient->nom }} {{ $patient->prenom }}</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('patients.edit', $patient->id_patient) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informations Personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>ID Patient</strong></label>
                        <p>#{{ $patient->id_patient }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Email</strong></label>
                        <p>{{ $patient->email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Téléphone</strong></label>
                        <p>{{ $patient->telephone }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Détails</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Date de Naissance</strong></label>
                        <p>{{ $patient->date_naissance->format('d/m/Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Sexe</strong></label>
                        <p>{{ $patient->sexe }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Adresse</strong></label>
                        <p>{{ $patient->adresse }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
