@extends('front.master')
@section('title', __('Login'))

@section('content')
    <div class="container">
        <div class="auth-card">
            <h1 class="h3 mb-1">{{ __('Welcome back') }}</h1>
            <p class="text-muted mb-4">{{ __('Log in to track orders and chat with us.') }}</p>

            <form method="POST" action="{{ route('login') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a class="small" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                        @endif
                    </div>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                </div>
                <button type="submit" class="btn btn-brand btn-lg">{{ __('Login') }}</button>
                <p class="text-center small mb-0">{{ __('New here?') }} <a href="{{ route('register') }}">{{ __('Create an account') }}</a></p>
            </form>
        </div>
    </div>
@endsection
