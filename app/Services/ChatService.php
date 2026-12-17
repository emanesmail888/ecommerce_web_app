<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewChatMessageNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Customer <-> admin chat about products.
 * The widget polls messagesAfter() every few seconds, so it works on any
 * host without a websocket server.
 */
class ChatService
{
    public function __construct(private AdminNotifier $notifier, private ImageService $images)
    {
    }

    /** One conversation per customer + product (or one "general" conversation). */
    public function open(User $user, ?Product $product = null): Conversation
    {
        $conversation = Conversation::query()
            ->where('user_id', $user->id)
            ->when($product, fn ($q) => $q->where('product_id', $product->id), fn ($q) => $q->whereNull('product_id'))
            ->first();

        return $conversation ?? Conversation::create([
            'user_id' => $user->id,
            'product_id' => $product?->id,
            'status' => 'open',
            'admin_unread' => 0,
            'user_unread' => 0,
        ]);
    }

    /** Send text, an image (stored as WebP + thumbnail in public/images/chat), or both. */
    public function send(Conversation $conversation, User $sender, ?string $body, ?UploadedFile $image = null): Message
    {
        $body = filled($body) ? trim($body) : null;
        $imageName = $image ? $this->images->store($image, 'chat') : null;
        $fromAdmin = $sender->isAdmin() && $sender->id !== $conversation->user_id;
        $notifyAdmins = false;

        $message = DB::transaction(function () use ($conversation, $sender, $body, $imageName, $fromAdmin, &$notifyAdmins) {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id,
                'is_admin' => $fromAdmin,
                'body' => $body,
                'image' => $imageName,
            ]);

            $conversation->last_message_at = now();
            $conversation->status = 'open';

            if ($fromAdmin) {
                $conversation->user_unread++;
            } else {
                // Notify admins only for the first unread message, not for every line.
                $notifyAdmins = (int) $conversation->admin_unread === 0;
                $conversation->admin_unread++;
            }

            $conversation->save();

            return $message;
        });

        if ($notifyAdmins) {
            $this->notifier->notify(new NewChatMessageNotification($message->load('conversation.product', 'sender')));
        }

        return $message->load('sender:id,name');
    }

    /** Messages newer than $afterId (polling), oldest first. */
    public function messagesAfter(Conversation $conversation, int $afterId = 0, int $limit = 100): Collection
    {
        return $conversation->messages()
            ->with('sender:id,name')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function markRead(Conversation $conversation, bool $byAdmin): void
    {
        $counter = $byAdmin ? 'admin_unread' : 'user_unread';

        if ((int) $conversation->{$counter} === 0) {
            return;
        }

        $conversation->messages()
            ->where('is_admin', ! $byAdmin)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->update([$counter => 0]);
    }

    public function close(Conversation $conversation): void
    {
        $conversation->update(['status' => 'closed']);
    }

    public function userConversations(User $user): Collection
    {
        return $user->conversations()
            ->with(['product:id,pro_name,pro_name_ar,image', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->get();
    }

    public function adminInbox(?string $status = null, ?string $search = null): LengthAwarePaginator
    {
        return Conversation::query()
            ->with(['user:id,name,email,avatar', 'product:id,pro_name,pro_name_ar,image', 'latestMessage'])
            ->has('messages')
            ->when($status === 'unread', fn ($q) => $q->where('admin_unread', '>', 0))
            ->when(in_array($status, ['open', 'closed'], true), fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->whereHas('user', fn ($u) => $u
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderByDesc('admin_unread')
            ->orderByDesc('last_message_at')
            ->paginate(20)
            ->withQueryString();
    }

    public function unreadForUser(User $user): int
    {
        return (int) $user->conversations()->sum('user_unread');
    }

    public function unreadForAdmins(): int
    {
        return (int) Conversation::where('admin_unread', '>', 0)->count();
    }
}
