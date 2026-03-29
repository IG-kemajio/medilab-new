@extends('layouts.app')
@section('title', 'Messages')
@section('content')

<div class="container-fluid py-4">
    <div class="row h-screen">

        <!-- LISTE CONTACTS (Gauche) -->
        <div class="col-md-3 border-end">
            <h5 class="mb-4"><i class="fas fa-comments"></i> Mes Contacts</h5>
            <div class="list-group">
                @foreach($employes as $emp)
                    <button type="button"
                            class="list-group-item list-group-item-action contact-btn"
                            onclick="selectContact({{ $emp->id_employe }}, '{{ $emp->nom }} {{ $emp->prenom }}')"
                            data-contact-id="{{ $emp->id_employe }}">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <strong>{{ substr($emp->nom, 0, 1) }}</strong>
                            </div>
                            <div>
                                <strong>{{ $emp->nom }} {{ $emp->prenom }}</strong>
                                <br>
                                <small class="text-muted">{{ $emp->fonction }}</small>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- CHAT (Droite) -->
        <div class="col-md-9 d-flex flex-column">

            <!-- Header -->
            <div class="border-bottom p-3 bg-light">
                <h5 id="contactName">Sélectionnez un contact</h5>
                <small class="text-muted">Online</small>
            </div>

            <!-- Messages -->
            <div id="messagesArea" class="flex-grow-1 p-3 overflow-auto" style="background-color: #f8f9fa;">
                <div class="text-center text-muted py-5">
                    <p>Sélectionnez un contact pour voir les messages</p>
                </div>
            </div>

            <!-- Input Message -->
            <div class="border-top p-3">
                <form id="messageForm" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" id="id_employe_to" name="id_employe_to" value="">

                    <textarea
                        id="contenu"
                        name="contenu"
                        class="form-control"
                        placeholder="Écrivez un message..."
                        rows="1"
                        maxlength="500"></textarea>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let currentContactId = null;

function selectContact(contactId, contactName) {
    currentContactId = contactId;
    document.getElementById('id_employe_to').value = contactId;
    document.getElementById('contactName').textContent = contactName;

    // Highlight le contact
    document.querySelectorAll('.contact-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[data-contact-id="${contactId}"]`).classList.add('active');

    // Charger les messages
    loadMessages(contactId);
}

function loadMessages(contactId) {
    fetch(`/messages/${contactId}/get`)
        .then(res => res.json())
        .then(messages => {
            const area = document.getElementById('messagesArea');
            area.innerHTML = '';

            if (messages.length === 0) {
                area.innerHTML = '<div class="text-center text-muted py-5"><p>Aucun message. Commencez une conversation!</p></div>';
                return;
            }

            messages.forEach(msg => {
                const isSent = msg.id_employe_from === {{ auth()->user()->id_employe }};
                addMessage(msg.contenu, isSent ? 'right' : 'left', msg.created_at);
            });
        })
        .catch(err => {
            console.error('Erreur:', err);
            document.getElementById('messagesArea').innerHTML = '<div class="text-center text-danger py-5"><p>Erreur lors du chargement</p></div>';
        });
}

// Envoyer message
document.getElementById('messageForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    if (!currentContactId) {
        alert('Sélectionnez un contact');
        return;
    }

    const contenu = document.getElementById('contenu').value.trim();
    if (!contenu) return;

    // Afficher le message immédiatement
    addMessage(contenu, 'right', new Date());

    try {
        const response = await fetch('{{ route("messages.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id_employe_to: currentContactId,
                contenu: contenu
            })
        });

        const data = await response.json();
        if (!data.success) {
            alert('Erreur lors de l\'envoi');
        }
    } catch (error) {
        console.error('Erreur:', error);
    }

    document.getElementById('contenu').value = '';
});

function addMessage(text, side, createdAt) {
    const area = document.getElementById('messagesArea');

    // Vider l'accueil
    if (area.querySelector('.text-center')) {
        area.innerHTML = '';
    }

    const messageDiv = document.createElement('div');
    messageDiv.className = `d-flex mb-3 ${side === 'right' ? 'justify-content-end' : 'justify-content-start'}`;

    const bgColor = side === 'right' ? 'bg-primary text-white' : 'bg-light text-dark';

    const time = new Date(createdAt).toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});

    messageDiv.innerHTML = `
        <div class="p-3 rounded ${bgColor}" style="max-width: 60%; word-wrap: break-word;">
            ${text}
            <br>
            <small class="text-muted">${time}</small>
        </div>
    `;

    area.appendChild(messageDiv);
    area.scrollTop = area.scrollHeight;
}

// Raffraîchir les messages toutes les 3 secondes
setInterval(() => {
    if (currentContactId) {
        loadMessages(currentContactId);
    }
}, 3000);
</script>

@endsection


