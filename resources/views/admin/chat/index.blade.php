@extends('admin.layouts.master')
@section('title', __('Product chat'))

@section('content')
    <h1 class="mb-4">{{ __('Product chat') }}</h1>
    <div class="chat-shell">
        @include('admin.chat.list')
        <section class="chat-main">
            <div class="m-auto text-center text-muted p-4">
                <i class="fa fa-comments-o fa-3x mb-2 d-block opacity-50"></i>
                {{ __('Select a conversation to reply.') }}
            </div>
        </section>
    </div>
@endsection
