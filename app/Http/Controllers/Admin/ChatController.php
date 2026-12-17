<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChatMessageRequest;
use App\Models\Conversation;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin inbox for customer questions. */
class ChatController extends Controller
{
    public function __construct(private ChatService $chat)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.chat.index', [
            'conversations' => $this->chat->adminInbox($request->query('status'), $request->query('q')),
            'current' => null,
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->chat->markRead($conversation, byAdmin: true);

        return view('admin.chat.show', [
            'conversations' => $this->chat->adminInbox($request->query('status'), $request->query('q')),
            'current' => $conversation->load(['user', 'product']),
            'messages' => $this->chat->messagesAfter($conversation, 0, 200),
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $messages = $this->chat->messagesAfter($conversation, (int) $request->query('after', 0));
        if ($messages->isNotEmpty()) {
            $this->chat->markRead($conversation->refresh(), byAdmin: true);
        }

        return response()->json(['messages' => $messages->map->toChatArray()]);
    }

    public function send(ChatMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $message = $this->chat->send($conversation, $request->user(), $request->validated('body'), $request->file('image'));

        return response()->json(['message' => $message->toChatArray()], 201);
    }

    public function close(Conversation $conversation): RedirectResponse
    {
        $this->chat->close($conversation);

        return back()->with('success', __('Conversation closed.'));
    }
}
