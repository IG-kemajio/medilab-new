@extends('layouts.app')

@section('title', 'Modifier Rendez-vous')

@section('content')
<h2 class="mb-4">Modifier Rendez-vous</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('rendezvous.update', $rendezvous) }}" method="POST">
            @csrf @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                        <option value="">Sélectionner un patient</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id_patient }}" {{ old('id_patient', $rendezvous->id_patient) == $patient->id_patient ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_patient')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="id_medecin" class="form-control @error('id_medecin') is-invalid @enderror">
                        <option value="">Sélectionner un médecin</option>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id_employe }}" {{ old('id_medecin', $rendezvous->id_medecin) == $medecin->id_employe ? 'selected' : '' }}>
                                {{ $medecin->nom }} {{ $medecin->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_medecin')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="date_rdv" class="form-control @error('date_rdv') is-invalid @enderror" value="{{ old('date_rdv', $rendezvous->date_rdv) }}">
                    @error('date_rdv')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Heure</label>
                    <input type="time" name="heure_rdv" class="form-control @error('heure_rdv') is-invalid @enderror" value="{{ old('heure_rdv', $rendezvous->heure_rdv) }}">
                    @error('heure_rdv')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

           <div class="mb-3">
    <label class="form-label">Statut</label>
    <select name="statut" class="form-control @error('statut') is-invalid @enderror">
        <option value="Planifié" {{ old('statut') == 'Planifié' ? 'selected' : '' }}>Planifié</option>
        <option value="Confirmé" {{ old('statut') == 'Confirmé' ? 'selected' : '' }}>Confirmé</option>
        <option value="Annulé" {{ old('statut') == 'Annulé' ? 'selected' : '' }}>Annulé</option>
        <option value="Complété" {{ old('statut') == 'Complété' ? 'selected' : '' }}>Complété</option>
    </select>
    @error('statut')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Motif</label>
    <textarea name="motif" class="form-control @error('motif') is-invalid @enderror" rows="3">{{ old('motif') }}</textarea>
    @error('motif')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('rendezvous.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
