<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function __construct(private ContactService $contacts)
    {
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $this->contacts->store($request->validated());

        return redirect()->route('contact_us')->with('success', __('Your message has been sent successfully!'));
    }
}
