@extends('layouts.app')
@section('title', 'Nouveau Stock')
@section('content')
<h2 class="mb-4">Ajouter un Stock</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('stocks.store') }}" method="POST">
            @csrf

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
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite" class="form-control @error('quantite') is-invalid @enderror" value="{{ old('quantite') }}">
                @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date Expiration</label>
                <input type="date" name="date_expiration" class="form-control @error('date_expiration') is-invalid @enderror" value="{{ old('date_expiration') }}">
                @error('date_expiration')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
