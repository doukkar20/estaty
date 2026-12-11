@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")

@section('pageHeading', __('Create a professional account'))

@section('metaDescription')
    {{ $seoInfo?->meta_description_vendor_signup }}
@endsection

@section('content')
    <main class="rafa-pro-signup container" aria-labelledby="pro-signup-title">
        <div class="rafa-pro-signup-intro">
            <h1 id="pro-signup-title">{{ __('Create a professional account') }}</h1>
            <p>{{ __('Create your account to publish and manage your listings.') }}</p>
        </div>

        <form class="rafa-pro-signup-form" action="{{ route('vendor.signup_submit') }}" method="POST">
            @csrf
            @if (Session::has('error'))
                <p class="alert alert-danger" role="alert">{{ __(Session::get('error')) }}</p>
            @endif

            <div class="rafa-pro-signup-field">
                <label for="account-name">{{ __('FullName') }}</label>
                <input id="account-name" name="name" class="form-control" type="text" autocomplete="name"
                    value="{{ old('name') }}" maxlength="255" required
                    @error('name') aria-invalid="true" aria-describedby="account-name-error" @enderror>
                @error('name')
                    <p class="text-danger" id="account-name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="rafa-pro-signup-field">
                <label for="account-email">{{ __('Email') }}</label>
                <input id="account-email" name="email" class="form-control" type="email" autocomplete="email"
                    value="{{ old('email') }}" maxlength="255" spellcheck="false" required
                    @error('email') aria-invalid="true" aria-describedby="account-email-error" @enderror>
                @error('email')
                    <p class="text-danger" id="account-email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="rafa-pro-signup-field">
                <label for="account-password">{{ __('Password') }}</label>
                <div class="rafa-pro-signup-password">
                    <input id="account-password" name="password" class="form-control" type="password"
                        autocomplete="new-password" minlength="6" required
                        aria-describedby="account-password-hint @error('password') account-password-error @enderror"
                        @error('password') aria-invalid="true" @enderror>
                    <button type="button" id="signup-password-toggle" class="rafa-pro-password-toggle"
                        aria-controls="account-password" data-show="{{ __('Show password') }}" data-hide="{{ __('Hide password') }}"
                        hidden>{{ __('Show password') }}</button>
                </div>
                <p id="account-password-hint">{{ __('At least 6 characters.') }}</p>
                @error('password')
                    <p class="text-danger" id="account-password-error">{{ $message }}</p>
                @enderror
            </div>

            @if ($recaptchaInfo->google_recaptcha_status == 1)
                <div>
                    {!! NoCaptcha::renderJs() !!}
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                        <p class="text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <button type="submit" class="rafa-button rafa-button-primary">{{ __('Create my account') }}</button>
            <p class="rafa-pro-signup-login">
                {{ __('Already have an account') }}? <a href="{{ route('vendor.login') }}">{{ __('Login') }}</a>
            </p>
        </form>
    </main>
@endsection

@section('script')
    <script>
        (() => {
            const password = document.getElementById('account-password');
            const toggle = document.getElementById('signup-password-toggle');
            toggle.hidden = false;
            toggle.addEventListener('click', () => {
                const show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                toggle.textContent = show ? toggle.dataset.hide : toggle.dataset.show;
            });
            document.querySelector('.rafa-pro-signup-form [aria-invalid="true"]')?.focus();
        })();
    </script>
@endsection
