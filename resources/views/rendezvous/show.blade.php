
@extends('layouts.app')
@section('title', 'Rendez-vous')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Rendez-vous #{{ $rendezvous->id_rendezvous }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('rendezvous.edit', $rendezvous) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('rendezvous.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Patient</label>
                <p>{{ $rendezvous->patient->nom }} {{ $rendezvous->patient->prenom }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Médecin</label>
                <p>{{ $rendezvous->medecin->nom }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Date</label>
                <p>{{ $rendezvous->date_rdv->format('d/m/Y') }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Heure</label>
                <p>{{ $rendezvous->heure_rdv }}</p>
            </div>
        </div>

        <div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label fw-bold">Statut</label>
        <p>
            <span class="badge bg-{{ $rendezvous->statut == 'Confirmé' ? 'success' : ($rendezvous->statut == 'Annulé' ? 'danger' : 'warning') }}">
                {{ $rendezvous->statut }}
            </span>
        </p>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Motif</label>
    <p>{{ $rendezvous->motif }}</p>
</div>
        </div>
    </div>
</div>
@endsection
