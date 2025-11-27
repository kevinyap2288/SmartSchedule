<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('chatbot.index', compact('user'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        
        // Gunakan API key dari user jika ada, jika tidak gunakan default dari config
        $apiKey = $user->open_router_api_key ?? config('services.open_router.api_key');
        
        if (!$apiKey) {
            return response()->json([
                'error' => 'Open Router API key belum diatur. Silakan set di Settings atau .env file.'
            ], 400);
        }

        try {
            // Call Open Router API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Smart Scheduler Chatbot',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini', // Default model, bisa diganti
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah asisten AI yang membantu influencer mengelola konten, jadwal posting, dan analisis performa. Berikan saran yang praktis dan relevan untuk influencer.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $request->message
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content'] ?? 'Maaf, tidak dapat memproses permintaan Anda.';
                
                return response()->json([
                    'success' => true,
                    'reply' => $reply
                ]);
            } else {
                $error = $response->json();
                return response()->json([
                    'error' => $error['error']['message'] ?? 'Terjadi kesalahan saat memproses permintaan.'
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}

