@extends('profile.layout')
@section('title', __('My address'))
@section('account-title', __('My address'))

@section('account')
    <div class="card-soft p-4">
        <form action="{{ route('updateAddress') }}" method="POST" class="row g-3">
            @csrf @method('PUT')
            <div class="col-12">
                <label class="form-label" for="fullName">{{ __('Full name') }}</label>
                <input id="fullName" name="fullName" class="form-control" value="{{ old('fullName', $address?->fullName) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="country">{{ __('Country') }}</label>
                <input id="country" name="country" class="form-control" value="{{ old('country', $address?->country) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="state">{{ __('State / Governorate') }}</label>
                <input id="state" name="state" class="form-control" value="{{ old('state', $address?->state) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="city">{{ __('City') }}</label>
                <input id="city" name="city" class="form-control" value="{{ old('city', $address?->city) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="pinCode">{{ __('Postal code') }}</label>
                <input id="pinCode" name="pinCode" class="form-control" value="{{ old('pinCode', $address?->pinCode) }}" required>
            </div>
            <div class="col-12"><button class="btn btn-brand">{{ __('Save address') }}</button></div>
        </form>
    </div>
@endsection
