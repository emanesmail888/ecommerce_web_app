@extends('front.master')
@section('title', $conversation->title)

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="chat-shell" id="chat"
             data-role="user"
             data-fetch-url="{{ route('chat.messages', $conversation) }}"
             data-send-url="{{ route('chat.send', $conversation) }}"
             data-last-id="{{ $messages->last()?->id ?? 0 }}"
             data-poll="{{ config('shop.chat_poll_ms') }}">

            <aside class="chat-list">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <strong>{{ __('Messages') }}</strong>
                    <a href="{{ route('chat.index') }}" class="small">{{ __('All') }}</a>
                </div>
                @foreach ($conversations as $item)
                    <a href="{{ route('chat.show', $item) }}" class="{{ $item->id === $conversation->id ? 'active' : '' }}">
                        <img src="{{ $item->product ? product_image($item->product->image, 'thumb') : asset('dist/img/placeholder.svg') }}" alt="">
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-medium text-truncate small">{{ $item->title }}</div>
                            <div class="text-muted text-truncate" style="font-size:.78rem">{{ $item->latestMessage?->preview }}</div>
                        </div>
                        @if ($item->user_unread && $item->id !== $conversation->id)<span class="badge rounded-pill text-bg-danger">{{ $item->user_unread }}</span>@endif
                    </a>
                @endforeach
            </aside>

            <section class="chat-main">
                <header class="chat-head">
                    @if ($conversation->product)
                        <img src="{{ product_image($conversation->product->image, 'thumb') }}" alt="">
                        <div class="min-w-0">
                            <a href="{{ route('product_details', $conversation->product_id) }}" class="fw-semibold text-dark d-block text-truncate">{{ $conversation->product->display_name }}</a>
                            <small class="text-muted">{{ money($conversation->product->final_price) }}</small>
                        </div>
                    @else
                        <div class="fw-semibold">{{ __('General question') }}</div>
                    @endif
                    <span class="ms-auto small text-success"><i class="fa fa-circle me-1" style="font-size:.55rem"></i>{{ __('Shop support') }}</span>
                </header>

                <div class="chat-body">
                    @forelse ($messages as $message)
                        @include('partials.chat.bubble', [
                            'mine' => ! $message->is_admin,
                            'meta' => ($message->is_admin ? __('Shop support').' · ' : '').$message->created_at->format('H:i'),
                        ])
                    @empty
                        <div class="chat-empty text-center text-muted my-auto">
                            <i class="fa fa-comments-o fa-3x mb-2 d-block opacity-50"></i>
                            {{ __('Send your first message – we usually answer within a few hours.') }}
                        </div>
                    @endforelse
                </div>

                @include('partials.chat.form', ['placeholder' => __('Type a message… (Enter to send)')])
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/chat.js') }}?v={{ filemtime(public_path('js/chat.js')) }}" defer></script>
@endpush
