<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Support\Str;

class NewContactMessageNotification extends AdminNotification
{
    public function __construct(private Contact $contact)
    {
    }

    protected function payload(): array
    {
        return [
            'kind' => 'contact',
            'title' => 'New contact message',
            'body' => ':name: :text',
            'params' => [
                'name' => trim($this->contact->name.' '.$this->contact->surname),
                'text' => Str::limit($this->contact->message, 80),
            ],
            'url' => route('admin.contacts.index', [], false),
            'icon' => 'fa-envelope',
            'color' => 'secondary',
        ];
    }
}
