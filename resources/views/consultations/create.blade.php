@extends('layouts.app')
@section('title', 'Nouvelle Consultation')
@section('content')
<h2 class="mb-4">Ajouter une Consultation</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('consultations.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                        <option value="">Sélectionner</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id_patient }}">{{ $patient->nom }} {{ $patient->prenom }}</option>
                        @endforeach
                    </select>
                    @error('id_patient')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="id_medecin" class="form-control @error('id_medecin') is-invalid @enderror">
                        <option value="">Sélectionner</option>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id_employe }}">{{ $medecin->nom }}</option>
                        @endforeach
                    </select>
                    @error('id_medecin')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date_consultation" class="form-control @error('date_consultation') is-invalid @enderror">
                @error('date_consultation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Diagnostic</label>
                <textarea name="diagnostic" class="form-control @error('diagnostic') is-invalid @enderror" rows="4"></textarea>
                @error('diagnostic')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Observation</label>
                <textarea name="observation" class="form-control @error('observation') is-invalid @enderror" rows="3"></textarea>
                @error('observation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
