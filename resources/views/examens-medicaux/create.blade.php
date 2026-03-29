
@extends('layouts.app')
@section('title', 'Nouvel Examen')
@section('content')
<h2 class="mb-4">Ajouter un Examen</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('examens-medicaux.store') }}" method="POST">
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
                <label class="form-label">Nom de l'Examen</label>
                <input type="text" name="nom_examen" class="form-control @error('nom_examen') is-invalid @enderror" value="{{ old('nom_examen') }}">
                @error('nom_examen')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="date_examen" class="form-control @error('date_examen') is-invalid @enderror" value="{{ old('date_examen') }}">
                    @error('date_examen')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Résultat</label>
                <textarea name="resultat" class="form-control @error('resultat') is-invalid @enderror" rows="4">{{ old('resultat') }}</textarea>
                @error('resultat')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('examens-medicaux.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
