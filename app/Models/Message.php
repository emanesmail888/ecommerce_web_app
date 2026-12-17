<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['conversation_id', 'sender_id', 'is_admin', 'body', 'image', 'read_at'];

    protected $casts = [
        'is_admin' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function imageUrl(string $size = 'full'): string
    {
        return app(\App\Services\ImageService::class)->url('chat', $this->image, $size);
    }

    /** Short text for conversation lists and notifications. */
    public function getPreviewAttribute(): string
    {
        return $this->body ?? '📷 '.__('Photo');
    }

    /** Shape sent to the chat widget (JSON). */
    public function toChatArray(): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'image' => $this->image ? $this->imageUrl() : null,
            'thumb' => $this->image ? $this->imageUrl('thumb') : null,
            'is_admin' => $this->is_admin,
            'sender' => $this->sender?->name,
            'time' => $this->created_at?->format('H:i'),
            'date' => $this->created_at?->translatedFormat('d M Y'),
        ];
    }
}
