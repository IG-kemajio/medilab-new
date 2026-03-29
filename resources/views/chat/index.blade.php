@extends('layouts.app')
@section('title', 'Chat IA Médical')
@section('content')

<div class="container-fluid mt-4">
    <div class="row">
        <!-- CHAT PRINCIPAL -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-comments me-2"></i>Chat IA Médical
                        </h5>
                        <button class="btn btn-sm btn-danger" onclick="clearChat()" title="Effacer l'historique">
                            <i class="fas fa-trash"></i> Effacer
                        </button>
                    </div>
                </div>

                <!-- MESSAGES -->
                <div class="card-body" id="chatBox" style="height: 500px; overflow-y: auto; background-color: #f8f9fa;">
                    @forelse($chats as $chat)
                        @if($chat->type === 'user')
                            <!-- Message Utilisateur -->
                            <div class="mb-3 text-end">
                                <div style="display: inline-block; max-width: 80%; background-color: #007bff; color: white; padding: 10px 15px; border-radius: 15px; border-bottom-right-radius: 0;">
                                    <p class="mb-0">{{ $chat->message }}</p>
                                    <small style="opacity: 0.8;">{{ $chat->created_at->format('H:i') }}</small>
                                </div>
                            </div>
                        @else
                            <!-- Message IA -->
                            <div class="mb-3 text-start">
                                <div style="display: inline-block; max-width: 80%; background-color: #e9ecef; color: #333; padding: 10px 15px; border-radius: 15px; border-bottom-left-radius: 0;">
                                    <strong style="color: #28a745;"></strong>
                                    <p class="mb-0 mt-2" style="font-size: 0.95rem;">
                                        {!! nl2br(e($chat->response)) !!}
                                    </p>
                                    <small style="opacity: 0.7;">{{ $chat->created_at->format('H:i') }}</small>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-comments" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-3">Aucun message. Posez votre première question!</p>
                        </div>
                    @endforelse

                    <!-- Loader -->
                    <div id="loader" style="display: none; text-align: center; padding: 20px;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted"> Chat IA traite votre question...</p>
                    </div>
                </div>

                <!-- INPUT -->
                <div class="card-footer bg-white border-top">
                    <form id="chatForm">
                        @csrf
                        <div class="input-group">
                            <input
                                type="text"
                                class="form-control form-control-lg"
                                id="messageInput"
                                placeholder="Posez votre question médicale..."
                                autocomplete="off"
                                required
                            >
                            <button class="btn btn-primary btn-lg" type="submit" id="sendBtn">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- SIDEBAR - EXEMPLES -->
        
                </div>
            </div>


            </div>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
document.getElementById('chatForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const messageInput = document.getElementById('messageInput');
    const message = messageInput.value.trim();

    if (!message) return;

    // Afficher loader
    document.getElementById('loader').style.display = 'block';
    document.getElementById('sendBtn').disabled = true;

    // Afficher message utilisateur
    addMessageToChat(message, 'user');
    messageInput.value = '';

    try {
        const response = await fetch('{{ route("chat.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        });

        const data = await response.json();

        if (data.success) {
            // Afficher réponse IA
            addMessageToChat(data.iaResponse, 'ia');
        } else {
            addMessageToChat('❌ Erreur lors du traitement', 'ia');
        }

    } catch (error) {
        console.error('Erreur:', error);
        addMessageToChat('❌ Erreur de connexion. Vérifiez votre clé API Google Gemini.', 'ia');
    } finally {
        document.getElementById('loader').style.display = 'none';
        document.getElementById('sendBtn').disabled = false;
        messageInput.focus();
    }
});

function addMessageToChat(message, type) {
    const chatBox = document.getElementById('chatBox');

    let html;
    if (type === 'user') {
        html = `
            <div class="mb-3 text-end">
                <div style="display: inline-block; max-width: 80%; background-color: #007bff; color: white; padding: 10px 15px; border-radius: 15px; border-bottom-right-radius: 0;">
                    <p class="mb-0">${message}</p>
                    <small style="opacity: 0.8;">${new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'})}</small>
                </div>
            </div>
        `;
    } else {
        html = `
            <div class="mb-3 text-start">
                <div style="display: inline-block; max-width: 80%; background-color: #e9ecef; color: #333; padding: 10px 15px; border-radius: 15px; border-bottom-left-radius: 0;">
                    <strong style="color: #28a745;">🤖 IA Gemini:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.95rem;">
                        ${message.replace(/\n/g, '<br>')}
                    </p>
                    <small style="opacity: 0.7;">${new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'})}</small>
                </div>
            </div>
        `;
    }

    chatBox.innerHTML += html;
    chatBox.scrollTop = chatBox.scrollHeight; // Auto scroll
}

function askQuestion(question) {
    document.getElementById('messageInput').value = question;
    document.getElementById('messageInput').focus();
}

function clearChat() {
    if (confirm('Êtes-vous sûr de vouloir effacer l\'historique?')) {
        fetch('{{ route("chat.clear") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then(() => {
            location.reload();
        });
    }
}
</script>

@endsection
