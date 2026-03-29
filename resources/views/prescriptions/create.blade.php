@extends('layouts.app')
@section('title', 'Nouvelle Prescription')
@section('content')
<h2 class="mb-4">Créer une Prescription</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('prescriptions.store') }}" method="POST">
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
                <label class="form-label">Médicament</label>
                <select name="id_medicament" class="form-control @error('id_medicament') is-invalid @enderror">
                    <option value="">Sélectionner</option>
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id_medicament }}">{{ $medicament->nom_medicament }}</option>
                    @endforeach
                </select>
                @error('id_medicament')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date_prescription" class="form-control @error('date_prescription') is-invalid @enderror" value="{{ old('date_prescription', now()->format('Y-m-d')) }}">
                @error('date_prescription')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Posologie</label>
                <input type="text" name="posologie" class="form-control @error('posologie') is-invalid @enderror" placeholder="Ex: 1 comprimé 3x par jour" value="{{ old('posologie') }}">
                @error('posologie')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Durée</label>
                    <input type="text" name="duree" class="form-control @error('duree') is-invalid @enderror" placeholder="Ex: 7 jours" value="{{ old('duree') }}">
                    @error('duree')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
               
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
