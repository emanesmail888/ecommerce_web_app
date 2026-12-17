@extends('profile.layout')
@section('title', __('Change password'))
@section('account-title', __('Change password'))

@section('account')
    <div class="card-soft p-4" style="max-width:560px">
        <form action="{{ route('updatePassword') }}" method="POST" class="d-grid gap-3">
            @csrf @method('PUT')
            <div>
                <label class="form-label" for="oldPassword">{{ __('Current password') }}</label>
                <input id="oldPassword" type="password" name="oldPassword" class="form-control" required autocomplete="current-password">
            </div>
            <div>
                <label class="form-label" for="newPassword">{{ __('New password') }}</label>
                <input id="newPassword" type="password" name="newPassword" class="form-control" required autocomplete="new-password" minlength="8">
            </div>
            <div>
                <label class="form-label" for="newPassword_confirmation">{{ __('Confirm new password') }}</label>
                <input id="newPassword_confirmation" type="password" name="newPassword_confirmation" class="form-control" required autocomplete="new-password">
            </div>
            <div><button class="btn btn-brand">{{ __('Update password') }}</button></div>
        </form>
    </div>
@endsection
