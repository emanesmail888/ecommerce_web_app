@extends('profile.layout')
@section('title', __('Profile picture'))
@section('account-title', __('Profile picture'))

@section('account')
    <div class="card-soft p-4" style="max-width:560px">
        <div class="d-flex align-items-center gap-4 mb-4">
            <img src="{{ avatar_url($user->avatar) }}" class="account-avatar" id="avatar-preview" alt="">
            <p class="text-muted small mb-0">{{ __('JPG, PNG or WebP, up to 10 MB. It will be converted to WebP automatically.') }}</p>
        </div>
        <form action="{{ route('updateProfileImage') }}" method="POST" enctype="multipart/form-data" class="d-grid gap-3">
            @csrf @method('PUT')
            <input type="file" name="image" class="form-control" accept="image/*" required
                   onchange="if (this.files[0]) document.getElementById('avatar-preview').src = URL.createObjectURL(this.files[0])">
            <div><button class="btn btn-brand">{{ __('Upload') }}</button></div>
        </form>
    </div>
@endsection
