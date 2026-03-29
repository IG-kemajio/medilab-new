@props(['title', 'subtitle' => '', 'icon' => 'fa-file', 'editRoute' => null, 'backRoute' => null])

<div class="container-fluid py-4">
    <!-- HEADER AVEC GRADIENT BOOTSTRAP -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body bg-primary text-white p-4 rounded-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- Titre à gauche -->
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white text-primary p-3 rounded-circle" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas {{ $icon }} fa-2x"></i>
                            </div>
                            <div>
                                <h2 class="text-white mb-1 fw-bold">{{ $title }}</h2>
                                @if($subtitle)
                                    <small class="text-white-50 fs-6">{{ $subtitle }}</small>
                                @endif
                            </div>
                        </div>

                        <!-- Boutons à droite -->
                        <div class="d-flex gap-2">
                            @if($editRoute)
                                <a href="{{ $editRoute }}" class="btn btn-warning btn-lg fw-bold">
                                    <i class="fas fa-pen-to-square me-2"></i>Modifier
                                </a>
                            @endif
                            @if($backRoute)
                                <a href="{{ $backRoute }}" class="btn btn-light text-primary btn-lg fw-bold">
                                    <i class="fas fa-arrow-left me-2"></i>Retour
                                </a>
                            @else
                                <a href="javascript:history.back()" class="btn btn-light text-primary btn-lg fw-bold">
                                    <i class="fas fa-arrow-left me-2"></i>Retour
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    <div class="row g-4">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .show-field {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 8px;
        border-left: 5px solid #0d6efd;
        transition: all 0.3s ease;
    }

    .show-field:hover {
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        transform: translateY(-2px);
    }

    .show-field-label {
        font-weight: 700;
        color: #0d6efd;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 0.75rem;
        display: block;
    }

    .show-field-value {
        font-size: 1.15rem;
        color: #212529;
        font-weight: 500;
    }

    .show-field-value.text-muted {
        color: #6c757d;
    }

    .card {
        border: 0;
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
    }

    .rounded-4 {
        border-radius: 1rem !important;
    }

    .bg-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%) !important;
    }
</style>
@endpush
