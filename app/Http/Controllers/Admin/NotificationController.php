<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.notifications.index', [
            'notifications' => $request->user()->notifications()->paginate(20),
        ]);
    }

    /** Polled by the bell in the admin top bar. */
    public function feed(Request $request, ChatService $chat): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'chats' => $chat->unreadForAdmins(),
            'items' => $user->notifications()->limit(8)->get()->map(fn (DatabaseNotification $n) => [
                'id' => $n->id,
                'title' => __($n->data['title'] ?? '', $n->data['params'] ?? []),
                'body' => __($n->data['body'] ?? '', $n->data['params'] ?? []),
                'icon' => $n->data['icon'] ?? 'fa-bell',
                'color' => $n->data['color'] ?? 'primary',
                'url' => route('admin.notifications.read', $n->id),
                'time' => $n->created_at->diffForHumans(),
                'read' => $n->read_at !== null,
            ]),
        ]);
    }

    /** Mark one as read and jump to its target page. */
    public function read(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('admin.index'));
    }

    public function readAll(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('success', __('All notifications marked as read.'));
    }
}
