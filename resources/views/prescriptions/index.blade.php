@extends('layouts.app')
@section('title', 'Prescriptions')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Prescriptions</h2>
    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvelle Prescription
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Médicament</th>
                    <th>Date</th>
                    <th>Posologie</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prescriptions as $prescription)
                    <tr>
                        <td>{{ $prescription->patient->nom }}</td>
                        <td>{{ $prescription->medecin->nom }}</td>
                        <td>{{ $prescription->medicament->nom_medicament ?? 'N/A' }}</td>
                        <td>{{ $prescription->date_prescription->format('d/m/Y') }}</td>
                        <td>{{ $prescription->posologie }}</td>
                        <td>{{ $prescription->duree }}</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('prescriptions.show', $prescription->id_prescription)"
                                :editRoute="route('prescriptions.edit', $prescription->id_prescription)"
                                :deleteRoute="route('prescriptions.destroy', $prescription->id_prescription)"
                                model="prescription"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Aucune prescription</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $prescriptions->links() }}</div>

@endsection
