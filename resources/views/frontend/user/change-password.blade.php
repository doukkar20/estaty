@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->change_password_page_title : __('Change Password') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', ['title' => __('Change Password')])
        <div class="container account-body">
            <form class="account-panel account-form is-narrow" action="{{ route('user.update_password') }}" method="POST">
                @csrf
                @if (Session::has('success'))
                    <p class="account-success" role="status">{{ Session::get('success') }}</p>
                @endif
                    <div class="account-field">
                        <label for="current_password">{{ __('Current Password') }}</label>
                        <input type="password" id="current_password" name="current_password" autocomplete="current-password" required @error('current_password') aria-invalid="true" aria-describedby="current_password-error" @enderror>
                        @error('current_password')
                            <p class="account-error" id="current_password-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="new_password">{{ __('New Password') }}</label>
                        <input type="password" id="new_password" name="new_password" autocomplete="new-password" required @error('new_password') aria-invalid="true" aria-describedby="new_password-error" @enderror>
                        @error('new_password')
                            <p class="account-error" id="new_password-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="new_password_confirmation">{{ __('Confirm Password') }}</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" required @error('new_password_confirmation') aria-invalid="true" aria-describedby="new_password_confirmation-error" @enderror>
                        @error('new_password_confirmation')
                            <p class="account-error" id="new_password_confirmation-error">{{ $message }}</p>
                        @enderror
                    </div>
                <button type="submit" class="rafa-button rafa-button-primary">{{ __('Change Password') }}</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
