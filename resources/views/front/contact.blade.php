@extends('front.master')
@section('title', __('Contact us'))

@section('content')
    <div class="page-head"><div class="container"><h1 class="h2 mb-1">{{ __('Contact us') }}</h1><p class="text-muted mb-0">{{ __('We usually reply within one working day.') }}</p></div></div>
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-soft p-4 h-100 d-grid gap-4">
                    <div class="d-flex gap-3"><i class="fa fa-map-marker fa-lg text-brand mt-1"></i><div><div class="fw-semibold">{{ __('Address') }}</div><div class="text-muted small">{{ __('Mansoura, Egypt') }}</div></div></div>
                    <div class="d-flex gap-3"><i class="fa fa-phone fa-lg text-brand mt-1"></i><div><div class="fw-semibold">{{ __('Phone') }}</div><div class="text-muted small" dir="ltr">+20 100 652 2346</div></div></div>
                    <div class="d-flex gap-3"><i class="fa fa-envelope fa-lg text-brand mt-1"></i><div><div class="fw-semibold">{{ __('Email') }}</div><div class="text-muted small">eman.info@hotmail.com</div></div></div>
                    <div class="d-flex gap-3"><i class="fa fa-comments fa-lg text-brand mt-1"></i><div><div class="fw-semibold">{{ __('Questions about a product?') }}</div><a class="small" href="{{ route('chat.index') }}">{{ __('Chat with us') }}</a></div></div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card-soft p-4">
                    @include('front.partials.errors')
                    <form action="{{ route('contact.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="name">{{ __('First name') }}</label>
                            <input id="name" name="name" class="form-control" value="{{ old('name', auth()->user()?->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="surname">{{ __('Last name') }}</label>
                            <input id="surname" name="surname" class="form-control" value="{{ old('surname') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">{{ __('Email') }}</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email', auth()->user()?->email) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="message">{{ __('Message') }}</label>
                            <textarea id="message" name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12"><button class="btn btn-brand px-4">{{ __('Send message') }}</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
