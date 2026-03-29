@extends('layouts.app')
@section('title', 'Modifier Prescription')
@section('content')
<h2 class="mb-4">Modifier Prescription</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('prescriptions.update', $prescription) }}" method="POST">
            @csrf @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id_patient }}" {{ $patient->id_patient == $prescription->id_patient ? 'selected' : '' }}>{{ $patient->nom }} {{ $patient->prenom }}</option>
                        @endforeach
                    </select>
                    @error('id_patient')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="id_medecin" class="form-control @error('id_medecin') is-invalid @enderror">
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id_employe }}" {{ $medecin->id_employe == $prescription->id_medecin ? 'selected' : '' }}>{{ $medecin->nom }}</option>
                        @endforeach
                    </select>
                    @error('id_medecin')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Médicament</label>
                <select name="id_medicament" class="form-control @error('id_medicament') is-invalid @enderror">
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id_medicament }}" {{ $medicament->id_medicament == $prescription->id_medicament ? 'selected' : '' }}>{{ $medicament->nom_medicament }}</option>
                    @endforeach
                </select>
                @error('id_medicament')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date_prescription" class="form-control @error('date_prescription') is-invalid @enderror" value="{{ old('date_prescription', $prescription->date_prescription) }}">
                @error('date_prescription')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Posologie</label>
                <input type="text" name="posologie" class="form-control @error('posologie') is-invalid @enderror" value="{{ old('posologie', $prescription->posologie) }}">
                @error('posologie')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Durée</label>
                    <input type="text" name="duree" class="form-control @error('duree') is-invalid @enderror" value="{{ old('duree', $prescription->duree) }}">
                    @error('duree')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
              
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
