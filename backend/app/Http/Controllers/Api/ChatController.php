<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Services\OpenRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $messages = ChatMessage::where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (ChatMessage $m) => [
                'id' => $m->id,
                'sender' => $m->sender,
                'message' => $m->message,
                'created_at_human' => $m->created_at?->translatedFormat('H:i'),
            ]);

        return response()->json(['data' => $messages]);
    }

    public function send(Request $request, OpenRouterService $ai): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $user = $request->user();
        $sessionId = 'user-'.$user->id;

        ChatMessage::create([
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'sender' => 'user',
            'message' => $validated['message'],
            'created_at' => now(),
        ]);

        $result = $ai->ask($user, $validated['message']);

        $assistantMessage = ChatMessage::create([
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'sender' => 'assistant',
            'message' => $result['reply'],
            'created_at' => now(),
        ]);

        return response()->json([
            'reply' => [
                'id' => $assistantMessage->id,
                'sender' => 'assistant',
                'message' => $assistantMessage->message,
                'created_at_human' => $assistantMessage->created_at?->translatedFormat('H:i'),
            ],
            'suggested_ticket' => $result['suggested_ticket'],
            'provider' => $result['provider'],
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        ChatMessage::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Riwayat percakapan berhasil dibersihkan.']);
    }
}
