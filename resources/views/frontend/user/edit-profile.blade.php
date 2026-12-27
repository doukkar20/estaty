@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->edit_profile_page_title : __('Edit Profile') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', ['title' => __('My profile')])
        <div class="container account-body">
            <form class="account-panel account-form" action="{{ route('user.update_profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if (Session::has('success'))
                    <p class="account-success" role="status">{{ Session::get('success') }}</p>
                @endif
                <div class="account-photo">
                    <img src="{{ $authUser->image ? asset('assets/img/users/' . $authUser->image) : asset('assets/img/blank-user.jpg') }}" alt="" width="88" height="88" data-photo-preview>
                    <div>
                        <label for="image">{{ __('Profile photo') }}</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png" aria-describedby="image-hint" data-photo>
                        <p class="account-hint" id="image-hint">{{ __('JPG or PNG, 4 MB maximum.') }}</p>
                        @error('image')
                            <p class="account-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <fieldset>
                    <legend>{{ __('Your details') }}</legend>
                    <div class="account-field">
                        <label for="name">{{ __('Name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $authUser->name) }}" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')
                            <p class="account-error" id="name-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="username">{{ __('Username') }}</label>
                        <input type="text" id="username" name="username" value="{{ old('username', $authUser->username) }}" autocomplete="username" required @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                        @error('username')
                            <p class="account-error" id="username-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="email">{{ __('Email') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $authUser->email) }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p class="account-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="phone">{{ __('Phone') }}</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $authUser->phone) }}" autocomplete="tel" placeholder="+212 6 12 34 56 78" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                        @error('phone')
                            <p class="account-error" id="phone-error">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>
                <fieldset>
                    <legend>{{ __('Your address') }}</legend>
                    <div class="account-field is-wide">
                        <label for="address">{{ __('Address') }}</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $authUser->address) }}" autocomplete="street-address" @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>
                        @error('address')
                            <p class="account-error" id="address-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="city">{{ __('City') }}</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $authUser->city) }}" autocomplete="address-level2" @error('city') aria-invalid="true" aria-describedby="city-error" @enderror>
                        @error('city')
                            <p class="account-error" id="city-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="zip_code">{{ __('Zip Code') }}</label>
                        <input type="text" id="zip_code" name="zip_code" value="{{ old('zip_code', $authUser->zip_code) }}" autocomplete="postal-code" inputmode="numeric" @error('zip_code') aria-invalid="true" aria-describedby="zip_code-error" @enderror>
                        @error('zip_code')
                            <p class="account-error" id="zip_code-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="state">{{ __('State') }}</label>
                        <input type="text" id="state" name="state" value="{{ old('state', $authUser->state) }}" autocomplete="address-level1" @error('state') aria-invalid="true" aria-describedby="state-error" @enderror>
                        @error('state')
                            <p class="account-error" id="state-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="country">{{ __('Country') }}</label>
                        <input type="text" id="country" name="country" value="{{ old('country', $authUser->country) }}" autocomplete="country-name" @error('country') aria-invalid="true" aria-describedby="country-error" @enderror>
                        @error('country')
                            <p class="account-error" id="country-error">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>
                <button type="submit" class="rafa-button rafa-button-primary">{{ __('Save my profile') }}</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
