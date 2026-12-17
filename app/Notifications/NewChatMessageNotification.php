<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Support\Str;

class NewChatMessageNotification extends AdminNotification
{
    public function __construct(private Message $message)
    {
    }

    protected function payload(): array
    {
        $conversation = $this->message->conversation;

        return [
            'kind' => 'chat',
            'title' => 'New question from :name',
            'body' => $conversation->product ? 'About ":product": :text' : ':text',
            'params' => [
                'name' => $this->message->sender?->name,
                'product' => $conversation->product?->pro_name,
                'text' => Str::limit($this->message->preview, 80),
            ],
            'url' => route('admin.chat.show', $conversation->id, false),
            'icon' => 'fa-comments',
            'color' => 'info',
        ];
    }
}
