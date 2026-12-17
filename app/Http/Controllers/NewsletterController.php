<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => __('Please enter your email address to subscribe.'),
            'email.email'    => __('Please enter a valid email address.'),
        ]);

        $email = strtolower(trim($validated['email']));

        // لو مشترك بالفعل، منعرضش خطأ — منقولّه إنه مشترك خلاص
        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => $email],
            ['ip_address' => $request->ip()]
        );

        $message = $subscriber->wasRecentlyCreated
            ? __('Thanks for subscribing!')
            : __('You are already subscribed.');

        // لو الطلب AJAX (من نفس الفورم اللي فيه data-no-loading مثلاً)
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
