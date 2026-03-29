@extends('layouts.app')
@section('title', 'Employé')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $employe->nom }} {{ $employe->prenom }}</h2>
    <div class="gap-2 d-flex">
        <a href="{{ route('employes.edit', $employe) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('employes.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Email</label>
                <p>{{ $employe->email }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Téléphone</label>
                <p>{{ $employe->telephone }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Rôle</label>
                <p><span class="badge bg-{{ $employe->role == 'Admin' ? 'danger' : ($employe->role == 'Médecin' ? 'primary' : ($employe->role == 'Pharmacien' ? 'warning' : 'info')) }}">{{ $employe->role }}</span></p>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Fonction</label>
                <p>{{ $employe->fonction }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
