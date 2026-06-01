<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Handle incoming chat messages using Google Gemini API.
     */
    public function handle(Request $request): JsonResponse
    {
        $message = $request->input('message');
        $apiUrl = env('OLLAMA_API_URL', 'http://localhost:11434/v1/chat/completions');
        $apiKey = env('OLLAMA_API_KEY', '');
        $model = env('OLLAMA_MODEL', 'llama3');

        try {
            $headers = [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ];
            
            if (!empty($apiKey)) {
                $headers['Authorization'] = 'Bearer ' . $apiKey;
            }

            $response = Http::withHeaders($headers)->post($apiUrl, [
                'model' => $model,
                'messages' => [
                    ['role' => 'user', 'content' => $message]
                ],
                'temperature' => 0.7
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content'] ?? "Désolé, je n'ai pas de réponse.";
                return response()->json(['reply' => $reply]);
            } else {
                $errorBody = $response->body();
                Log::error('Erreur API Ollama/OpenAI', ['response' => $errorBody]);
                return response()->json(['reply' => "Désolé, l'IA a rencontré une erreur. Détails: " . substr($errorBody, 0, 150)]);
            }
        } catch (\Exception $e) {
            Log::error('Exception API Ollama', ['message' => $e->getMessage()]);
            return response()->json(['reply' => "Désolé, une erreur serveur est survenue."]);
        }
    }
}
