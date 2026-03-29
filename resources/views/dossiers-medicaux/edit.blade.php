@extends('layouts.app')
@section('title', 'Modifier Dossier')
@section('content')
<h2 class="mb-4">Modifier Dossier Médical</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('dossiers-medicaux.update', $dossierMedical) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Patient</label>
                <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id_patient }}" {{ $patient->id_patient == $dossierMedical->id_patient ? 'selected' : '' }}>{{ $patient->nom }} {{ $patient->prenom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date de Création</label>
                <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', $dossierMedical->date_creation) }}">
                @error('date_creation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Information Médicale</label>
                <textarea name="information_medical" class="form-control @error('information_medical') is-invalid @enderror" rows="5">{{ old('information_medical', $dossierMedical->information_medical) }}</textarea>
                @error('information_medical')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('dossiers-medicaux.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
