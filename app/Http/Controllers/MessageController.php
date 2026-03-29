<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Employe;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $employes = Employe::where('id_employe', '!=', auth()->user()->id_employe)
                           ->select('id_employe', 'nom', 'prenom', 'fonction')
                           ->orderBy('nom')
                           ->get();

        return view('messages.index', compact('employes'));
    }

    public function getMessages($contactId)
    {
        $messages = Message::where(function ($query) use ($contactId) {
                        $query->where('id_employe_from', auth()->user()->id_employe)
                              ->where('id_employe_to', $contactId);
                    })
                    ->orWhere(function ($query) use ($contactId) {
                        $query->where('id_employe_from', $contactId)
                              ->where('id_employe_to', auth()->user()->id_employe);
                    })
                    ->with('from')
                    ->orderBy('created_at', 'asc')
                    ->get();

        // Marquer les messages comme lus
        Message::where('id_employe_to', auth()->user()->id_employe)
                ->where('id_employe_from', $contactId)
                ->where('lu', false)
                ->update(['lu' => true]);

        return response()->json($messages);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'id_employe_to' => 'required|exists:employes,id_employe',
            'contenu' => 'required|string|max:500'
        ]);

        $message = Message::create([
            'id_employe_from' => auth()->user()->id_employe,
            'id_employe_to' => $validated['id_employe_to'],
            'contenu' => $validated['contenu']
        ]);

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function getUnreadCount()
    {
        $count = Message::where('id_employe_to', auth()->user()->id_employe)
                       ->where('lu', false)
                       ->count();

        return response()->json(['count' => $count]);
    }
}
