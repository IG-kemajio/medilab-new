@extends('layouts.app')
@section('title', 'Modifier Stock')
@section('content')
<h2 class="mb-4">Modifier Stock</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('stocks.update', $stock) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Médicament</label>
                <select name="id_medicament" class="form-control @error('id_medicament') is-invalid @enderror">
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id_medicament }}" {{ $medicament->id_medicament == $stock->id_medicament ? 'selected' : '' }}>{{ $medicament->nom_medicament }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite" class="form-control @error('quantite') is-invalid @enderror" value="{{ old('quantite', $stock->quantite) }}">
                @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Date Expiration</label>
                <input type="date" name="date_expiration" class="form-control @error('date_expiration') is-invalid @enderror" value="{{ old('date_expiration', $stock->date_expiration) }}">
                @error('date_expiration')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
