@extends('admin.layouts.master')
@section('title', __('Notifications'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="mb-0">{{ __('Notifications') }}</h1>
        <form action="{{ route('admin.notifications.readAll') }}" method="POST">@csrf
            <button class="btn btn-light"><i class="fa fa-check me-1"></i>{{ __('Mark all as read') }}</button>
        </form>
    </div>

    <div class="panel">
        @forelse ($notifications as $n)
            <a href="{{ route('admin.notifications.read', $n->id) }}" class="bell-item {{ $n->read_at ? '' : 'unread' }}">
                <span class="ic text-bg-{{ $n->data['color'] ?? 'primary' }}"><i class="fa {{ $n->data['icon'] ?? 'fa-bell' }}"></i></span>
                <span class="flex-grow-1">
                    <span class="fw-semibold d-block">{{ __($n->data['title'] ?? '', $n->data['params'] ?? []) }}</span>
                    <span class="text-muted small">{{ __($n->data['body'] ?? '', $n->data['params'] ?? []) }}</span>
                </span>
                <span class="small text-muted text-nowrap">{{ $n->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <div class="p-5 text-center text-muted">{{ __('You are all caught up!') }}</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
