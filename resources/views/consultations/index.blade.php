@extends('layouts.app')
@section('title', 'Consultations')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Consultations</h2>
    <a href="{{ route('consultations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvelle Consultation
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Diagnostic</th>
                    <th>Observation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $consultation)
                    <tr>
                        <td>{{ $consultation->patient->nom }}</td>
                        <td>{{ $consultation->medecin->nom }}</td>
                        <td>{{ $consultation->date_consultation->format('d/m/Y') }}</td>
                        <td>{{ substr($consultation->diagnostic, 0, 25) }}...</td>
                        <td>{{ $consultation->observation ? substr($consultation->observation, 0, 25) . '...' : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">Aucune consultation</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $consultations->links() }}</div>
@endsection
