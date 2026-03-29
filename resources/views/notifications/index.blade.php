@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Notifications</h2>
    @if($notifications->where('read_at', null)->count() > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-double me-2"></i>Marquer tout comme lu
            </button>
        </form>
    @endif
</div>

@if($notifications->count() > 0)
    <div class="card">
        <div class="list-group list-group-flush">
            @foreach($notifications as $notification)
                <div class="list-group-item {{ !$notification->isRead() ? 'bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div style="flex: 1;">
                            <h5 class="mb-1">
                                @if($notification->type == 'rdv_created')
                                    <i class="fas fa-calendar-plus text-success me-2"></i>Nouveau RDV
                                @elseif($notification->type == 'rdv_cancelled')
                                    <i class="fas fa-calendar-times text-danger me-2"></i>RDV Annulé
                                @else
                                    <i class="fas fa-bell text-info me-2"></i>Notification
                                @endif
                            </h5>
                            <p class="mb-1">{{ $notification->message }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="ms-3">
                            @if(!$notification->isRead())
                                <form action="{{ route('notifications.read', $notification) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check me-2"></i>Marquer comme lu
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-success">Lue</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@else
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>Aucune notification
    </div>
@endif
@endsection
