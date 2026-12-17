<?php

namespace App\Services;

use App\Models\Contact;
use App\Notifications\NewContactMessageNotification;

class ContactService
{
    public function __construct(private AdminNotifier $notifier)
    {
    }

    public function store(array $data): Contact
    {
        $contact = Contact::create($data);
        $this->notifier->notify(new NewContactMessageNotification($contact));

        return $contact;
    }
}
