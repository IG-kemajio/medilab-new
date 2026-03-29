@extends('layouts.app')
@section('title', 'Modifier Consultation')
@section('content')
<h2 class="mb-4">Modifier Consultation</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('consultations.update', $consultation) }}" method="POST">
            @csrf @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="id_patient" class="form-control @error('id_patient') is-invalid @enderror">
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id_patient }}" {{ $patient->id_patient == $consultation->id_patient ? 'selected' : '' }}>{{ $patient->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="id_medecin" class="form-control @error('id_medecin') is-invalid @enderror">
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id_employe }}" {{ $medecin->id_employe == $consultation->id_medecin ? 'selected' : '' }}>{{ $medecin->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date_consultation" class="form-control @error('date_consultation') is-invalid @enderror" value="{{ old('date_consultation', $consultation->date_consultation) }}">
                @error('date_consultation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Diagnostic</label>
                <textarea name="diagnostic" class="form-control @error('diagnostic') is-invalid @enderror" rows="4">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                @error('diagnostic')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Observation</label>
                <textarea name="observation" class="form-control @error('observation') is-invalid @enderror" rows="3">{{ old('observation', $consultation->observation) }}</textarea>
                @error('observation')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
