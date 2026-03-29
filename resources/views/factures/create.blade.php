@extends('layouts.app')
@section('title', 'Nouvelle Facture')
@section('content')
<h2 class="mb-4">Ajouter une Facture</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('factures.store') }}" method="POST">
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

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="date_facture" class="form-control @error('date_facture') is-invalid @enderror" value="{{ old('date_facture') }}">
                    @error('date_facture')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Montant Total</label>
                    <input type="number" name="montant_total" class="form-control @error('montant_total') is-invalid @enderror" step="0.01" value="{{ old('montant_total') }}">
                    @error('montant_total')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Statut de Paiement</label>
                <select name="statut_paiement" class="form-control @error('statut_paiement') is-invalid @enderror">
                    <option value="En attente">En attente</option>
                    <option value="Payée">Payée</option>
                    <option value="Annulée">Annulée</option>
                </select>
                @error('statut_paiement')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('factures.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
