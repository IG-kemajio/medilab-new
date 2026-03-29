@extends('layouts.app')
@section('title', 'Patients')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Patients</h2>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouveau Patient
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Sexe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td>{{ $patient->id_patient }}</td>
                        <td>{{ $patient->nom }}</td>
                        <td>{{ $patient->prenom }}</td>
                        <td>{{ $patient->email }}</td>
                        <td>{{ $patient->telephone }}</td>
                        <td>{{ $patient->adresse }}</td>
                        <td>{{ $patient->sexe }}</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('patients.show', $patient->id_patient)"
                                :editRoute="route('patients.edit', $patient->id_patient)"
                                :deleteRoute="route('patients.destroy', $patient->id_patient)"
                                model="patient"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Aucun patient</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $patients->links() }}</div>

@endsection
