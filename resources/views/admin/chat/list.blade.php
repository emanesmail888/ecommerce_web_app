<aside class="chat-list" style="display:block">
    <form method="GET" action="{{ route('admin.chat.index') }}" class="p-2 border-bottom d-grid gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="{{ __('Search customer') }}">
        <div class="btn-group btn-group-sm">
            @foreach (['' => __('All'), 'unread' => __('Unread'), 'open' => __('Open'), 'closed' => __('Closed')] as $key => $label)
                <a href="{{ route('admin.chat.index', array_filter(['status' => $key, 'q' => request('q')])) }}" class="btn {{ request('status', '') === $key ? 'btn-ink' : 'btn-light' }}">{{ $label }}</a>
            @endforeach
        </div>
    </form>
    @forelse ($conversations as $item)
        <a href="{{ route('admin.chat.show', [$item] + request()->only('status', 'q')) }}" class="{{ $current?->id === $item->id ? 'active' : '' }}">
            <img src="{{ $item->product ? product_image($item->product->image, 'thumb') : avatar_url($item->user?->avatar) }}" alt="">
            <div class="min-w-0 flex-grow-1">
                <div class="d-flex justify-content-between gap-2">
                    <span class="fw-semibold small text-truncate">{{ $item->user?->name }}</span>
                    <span class="text-muted" style="font-size:.7rem">{{ $item->last_message_at?->diffForHumans(short: true) }}</span>
                </div>
                <div class="small text-truncate">{{ $item->title }}</div>
                <div class="text-muted text-truncate" style="font-size:.78rem">{{ $item->latestMessage?->preview }}</div>
            </div>
            @if ($item->admin_unread)<span class="badge rounded-pill text-bg-danger">{{ $item->admin_unread }}</span>@endif
        </a>
    @empty
        <div class="p-4 text-center text-muted small">{{ __('No conversations yet') }}</div>
    @endforelse
    <div class="p-2">{{ $conversations->links('pagination::simple-bootstrap-5') }}</div>
</aside>
