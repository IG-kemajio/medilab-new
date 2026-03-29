
@extends('layouts.app')
@section('title', 'Nouveau Dossier')
@section('content')
<h2 class="mb-4">Créer un Dossier Médical</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('dossiers-medicaux.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Patient</label>
                <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                    <option value="">Sélectionner</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id_patient }}">{{ $patient->nom }} {{ $patient->prenom }}</option>
                    @endforeach
                </select>
                @error('id_patient')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date de Création</label>
                <input type="date" name="date_creation" class="form-control @error('date_creation') is-invalid @enderror" value="{{ old('date_creation', now()->format('Y-m-d')) }}">
                @error('date_creation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Information Médicale</label>
                <textarea name="information_medical" class="form-control @error('information_medical') is-invalid @enderror" rows="5" placeholder="Antécédents, allergies, médicaments actuels, notes...">{{ old('information_medical') }}</textarea>
                @error('information_medical')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('dossiers-medicaux.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
