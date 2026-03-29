<?php
namespace App\Http\Controllers;
use App\Models\Chat;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $chats = Chat::where('id_employe', auth()->user()->id_employe)
                     ->orderBy('created_at', 'asc')
                     ->get();
        return view('chat.index', compact('chats'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        Chat::create([
            'id_employe' => auth()->user()->id_employe,
            'message' => $validated['message'],
            'response' => '',
            'type' => 'user'
        ]);

        $iaResponse = $this->callOllamaAPI($validated['message']);

        Chat::create([
            'id_employe' => auth()->user()->id_employe,
            'message' => '',
            'response' => $iaResponse,
            'type' => 'ia'
        ]);

        return response()->json([
            'success' => true,
            'userMessage' => $validated['message'],
            'iaResponse' => $iaResponse
        ]);
    }

    private function callOllamaAPI($userMessage)
    {
        try {
            $url = 'http://127.0.0.1:11434/api/generate';

 $prompt = "Tu es un médecin expert. Réponds simplement en français.

Question: $userMessage

Donne une réponse médicale courte et précise.";

            $payload = json_encode([
                'model' => 'neural-chat',
                'prompt' => $prompt,
                'stream' => false
            ]);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode != 200) {
                return "❌ Erreur OLLAMA HTTP $httpCode";
            }

            $data = json_decode($response, true);

            if (!isset($data['response'])) {
                return "❌ Pas de réponse OLLAMA";
            }

            return trim($data['response']);

        } catch (\Exception $e) {
            return "❌ Erreur: " . $e->getMessage();
        }
    }

    public function clear()
    {
        Chat::where('id_employe', auth()->user()->id_employe)->delete();
        return response()->json(['success' => true]);
    }
}
