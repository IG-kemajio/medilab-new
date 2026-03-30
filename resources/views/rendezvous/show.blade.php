@extends('layouts.app')
@section('title', 'Rendez-vous')
@section('content')

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Rendez-vous #{{ $rendezvous->id_rendezvous }}</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('rendezvous.edit', $rendezvous->id_rendezvous) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('rendezvous.index') }}" class="btn btn-secondary">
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
                    <h5 class="mb-0">Informations du Rendez-vous</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Patient</strong></label>
                        <p>
                            @if($rendezvous->patient)
                                <a href="{{ route('patients.show', $rendezvous->patient->id_patient) }}">{{ $rendezvous->patient->nom }} {{ $rendezvous->patient->prenom }}</a>
                            @else
                                Non assigné
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Médecin</strong></label>
                        <p>
                            @if($rendezvous->medecin)
                                {{ $rendezvous->medecin->nom }} {{ $rendezvous->medecin->prenom }}
                            @else
                                Non assigné
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Date</strong></label>
                        <p>
                            @if($rendezvous->date)
                                {{ \Carbon\Carbon::parse($rendezvous->date)->format('d/m/Y') }}
                            @else
                                Non défini
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Heure</strong></label>
                        <p>
                            @if($rendezvous->heure)
                                {{ $rendezvous->heure }}
                            @else
                                Non défini
                            @endif
                        </p>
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
                        <label class="form-label"><strong>Motif</strong></label>
                        <p>{{ $rendezvous->motif ?? 'Non renseigné' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Statut</strong></label>
                        <p>
                            @if($rendezvous->statut === 'Confirmé')
                                <span class="badge bg-success">Confirmé</span>
                            @elseif($rendezvous->statut === 'Planifié')
                                <span class="badge bg-warning">Planifié</span>
                            @elseif($rendezvous->statut === 'Complété')
                                <span class="badge bg-info">Complété</span>
                            @else
                                <span class="badge bg-danger">{{ $rendezvous->statut }}</span>
                            @endif
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
