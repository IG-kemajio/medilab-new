@extends('layouts.app')
@section('title', 'Examen')
@section('content')

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>{{ $examenMedical->nom_examen }}</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('examens-medicaux.edit', $examenMedical) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('examens-medicaux.index') }}" class="btn btn-secondary">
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
                    <h5 class="mb-0">Informations de l'Examen</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Patient</strong></label>
                        <p>
                            @if($examenMedical->patient)
                                <a href="{{ route('patients.show', $examenMedical->patient->id_patient) }}">
                                    {{ $examenMedical->patient->nom }} {{ $examenMedical->patient->prenom }}
                                </a>
                            @else
                                Non assigné
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Médecin</strong></label>
                        <p>
                            @if($examenMedical->medecin)
                                {{ $examenMedical->medecin->nom }} {{ $examenMedical->medecin->prenom }}
                            @else
                                Non assigné
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Type d'Examen</strong></label>
                        <p>{{ $examenMedical->nom_examen }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Résultats</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Date de l'Examen</strong></label>
                        <p>{{ $examenMedical->date_examen->format('d/m/Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Résultat</strong></label>
                        <p>{{ $examenMedical->resultat ?? 'En attente' }}</p>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
