<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatMessageRequest;
use App\Models\Conversation;
use App\Models\Product;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Customer side of the product chat. */
class ChatController extends Controller
{
    public function __construct(private ChatService $chat)
    {
    }

    public function index(Request $request): View
    {
        return view('front.chat.index', ['conversations' => $this->chat->userConversations($request->user())]);
    }

    /** "Ask about this product" – opens (or reuses) the conversation for that product. */
    public function start(Request $request, ?Product $product = null): RedirectResponse
    {
        $conversation = $this->chat->open($request->user(), $product);

        if ($request->filled('body')) {
            $request->validate(['body' => 'string|max:2000']);
            $this->chat->send($conversation, $request->user(), $request->input('body'));
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorizeOwner($request, $conversation);
        $this->chat->markRead($conversation, byAdmin: false);

        return view('front.chat.show', [
            'conversation' => $conversation->load('product'),
            'messages' => $this->chat->messagesAfter($conversation, 0, 200),
            'conversations' => $this->chat->userConversations($request->user()),
        ]);
    }

    /** Polling endpoint: GET ?after={lastId} */
    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);

        $messages = $this->chat->messagesAfter($conversation, (int) $request->query('after', 0));
        if ($messages->isNotEmpty()) {
            $this->chat->markRead($conversation->refresh(), byAdmin: false);
        }

        return response()->json(['messages' => $messages->map->toChatArray()]);
    }

    public function send(ChatMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);

        $message = $this->chat->send($conversation, $request->user(), $request->validated('body'), $request->file('image'));

        return response()->json(['message' => $message->toChatArray()], 201);
    }

    private function authorizeOwner(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);
    }
}
