@props(['showRoute', 'editRoute', 'deleteRoute', 'model' => 'item'])

<div class="d-flex gap-2">
    <!-- Bouton Voir -->
    @if($showRoute)
        <a href="{{ $showRoute }}" class="btn btn-sm btn-outline-info action-btn-hover">
            <i class="fas fa-eye me-1"></i> Voir
        </a>
    @endif

    <!-- Bouton Modifier -->
    @if($editRoute)
        <a href="{{ $editRoute }}" class="btn btn-sm btn-outline-warning action-btn-hover">
            <i class="fas fa-edit me-1"></i> Modifier
        </a>
    @endif

    <!-- Bouton Supprimer -->
    @if($deleteRoute)
        <form action="{{ $deleteRoute }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger action-btn-hover"
                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce {{ $model }}?')">
                <i class="fas fa-trash me-1"></i> Supprimer
            </button>
        </form>
    @endif
</div>

<style>
    .action-btn-hover {
        transition: all 0.3s ease;
        transform: translateY(0);
        box-shadow: none;
        background-color: transparent !important;
    }

    .action-btn-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        font-weight: bold;
    }

    .btn-outline-info.action-btn-hover:hover {
        background-color: #0dcaf0 !important;
        border-color: #0dcaf0 !important;
        color: white !important;
    }

    .btn-outline-warning.action-btn-hover:hover {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: #333 !important;
    }

    .btn-outline-danger.action-btn-hover:hover {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        color: white !important;
    }
</style>




