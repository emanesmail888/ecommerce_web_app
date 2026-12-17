@extends('profile.layout')
@section('title', __('Messages'))
@section('account-title', __('Messages'))

@section('account')
    <div class="card-soft p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="fw-semibold">{{ __('Need help?') }}</div>
            <div class="small text-muted">{{ __('Ask about a product from its page, or start a general question here.') }}</div>
        </div>
        <form action="{{ route('chat.start') }}" method="POST">@csrf
            <button class="btn btn-brand"><i class="fa fa-plus me-1"></i>{{ __('New question') }}</button>
        </form>
    </div>

    @forelse ($conversations as $conversation)
        <a href="{{ route('chat.show', $conversation) }}" class="card-soft p-3 mb-2 d-flex gap-3 align-items-center text-dark">
            @if ($conversation->product)
                <img src="{{ product_image($conversation->product->image, 'thumb') }}" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:10px">
            @else
                <span class="d-grid place-items-center bg-brand-soft text-brand rounded-3" style="width:52px;height:52px;display:grid;place-items:center"><i class="fa fa-question fa-lg"></i></span>
            @endif
            <div class="flex-grow-1 min-w-0">
                <div class="fw-semibold text-truncate">{{ $conversation->title }}</div>
                <div class="small text-muted text-truncate">{{ $conversation->latestMessage?->preview ?? __('No messages yet') }}</div>
            </div>
            <div class="text-end small text-muted">
                {{ $conversation->last_message_at?->diffForHumans() }}
                @if ($conversation->user_unread)<div><span class="badge rounded-pill text-bg-danger">{{ $conversation->user_unread }}</span></div>@endif
            </div>
        </a>
    @empty
        <div class="empty-state card-soft">
            <i class="fa fa-comments-o"></i>
            <h5>{{ __('No conversations yet') }}</h5>
            <p class="text-muted">{{ __('Open any product and press "Ask" to send us a question.') }}</p>
        </div>
    @endforelse
@endsection
