@extends('layouts.app')
@section('title', 'Examens Médicaux')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Examens Médicaux</h2>
    <a href="{{ route('examens-medicaux.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvel Examen
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Type Examen</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Résultat</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($examens as $examen)
                    <tr>
                        <td>{{ $examen->patient->nom }}</td>
                        <td>{{ $examen->nom_examen }}</td>
                        <td>{{ $examen->medecin->nom }}</td>
                        <td>{{ $examen->date_examen->format('d/m/Y') }}</td>
                        <td>{{ substr($examen->resultat, 0, 25) }}...</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('examens-medicaux.show', $examen->id_examen)"
                                :editRoute="route('examens-medicaux.edit', $examen->id_examen)"
                                :deleteRoute="route('examens-medicaux.destroy', $examen->id_examen)"
                                model="examen"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Aucun examen</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $examens->links() }}</div>

@endsection
