@extends('admin.layouts.master')
@section('title', __('Product chat'))

@section('content')
    <h1 class="mb-4">{{ __('Product chat') }}</h1>
    <div class="chat-shell" id="chat"
         data-role="admin"
         data-fetch-url="{{ route('admin.chat.messages', $current) }}"
         data-send-url="{{ route('admin.chat.send', $current) }}"
         data-last-id="{{ $messages->last()?->id ?? 0 }}"
         data-poll="{{ config('shop.chat_poll_ms') }}">

        @include('admin.chat.list')

        <section class="chat-main">
            <header class="chat-head">
                <img src="{{ avatar_url($current->user?->avatar) }}" alt="" style="border-radius:50%">
                <div class="min-w-0">
                    <div class="fw-semibold">{{ $current->user?->name }}</div>
                    <small class="text-muted">{{ $current->user?->email }}</small>
                </div>
                @if ($current->product)
                    <a href="{{ route('product_details', $current->product_id) }}" target="_blank" class="ms-auto d-flex align-items-center gap-2 text-dark small border rounded-3 p-1 pe-2">
                        <img src="{{ product_image($current->product->image, 'thumb') }}" alt="" style="width:36px;height:36px">
                        <span class="text-truncate" style="max-width:180px">{{ $current->product->display_name }}</span>
                    </a>
                @endif
                @if ($current->status === 'open')
                    <form action="{{ route('admin.chat.close', $current) }}" method="POST" class="{{ $current->product ? '' : 'ms-auto' }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-light" title="{{ __('Close conversation') }}"><i class="fa fa-check"></i> {{ __('Close') }}</button>
                    </form>
                @else
                    <span class="badge text-bg-secondary {{ $current->product ? '' : 'ms-auto' }}">{{ __('Closed') }}</span>
                @endif
            </header>

            <div class="chat-body">
                @foreach ($messages as $message)
                    @include('partials.chat.bubble', [
                        'mine' => $message->is_admin,
                        'meta' => ($message->is_admin ? $message->sender?->name.' · ' : '').$message->created_at->format('d/m H:i'),
                    ])
                @endforeach
            </div>

            @include('partials.chat.form', ['placeholder' => __('Write a reply… (Enter to send)')])
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/chat.js') }}?v={{ filemtime(public_path('js/chat.js')) }}" defer></script>
@endpush
