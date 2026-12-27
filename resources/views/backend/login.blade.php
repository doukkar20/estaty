<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- required meta tags --}}
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    {{-- title --}}
    <title>{{ __('Admin Login') . ' | ' . $websiteInfo->website_title }}</title>

    {{-- fav icon --}}
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/' . $websiteInfo->favicon) }}">

    {{-- bootstrap css --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    {{-- login css --}}
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-login.css') }}?v=20261227">
</head>

<body>
    {{-- login form start --}}
    <div class="login-page">
        <div class="form">
            @if (!empty($websiteInfo->logo))
                <img class="login-logo" src="{{ asset('assets/img/' . $websiteInfo->logo) }}" alt="RAFAIMMOBILIER">
            @endif
            <h1>{{ __('Admin Login') }}</h1>
            @if (session()->has('alert'))
                <div class="alert alert-danger fade show" role="alert">
                    <strong>{{ session('alert') }}</strong>
                </div>
            @endif

            <form class="login-form" action="{{ route('admin.auth') }}" method="POST">
                @csrf
                <label for="username">{{ __('Username') }}</label>
                <input type="text" id="username" name="username" autocomplete="username" autocapitalize="none" required autofocus>
                @if ($errors->has('username'))
                    <p class="text-danger text-left">{{ $errors->first('username') }}</p>
                @endif

                <label for="password">{{ __('Password') }}</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                @if ($errors->has('password'))
                    <p class="text-danger text-left">{{ $errors->first('password') }}</p>
                @endif

                <button type="submit">{{ __('Login') }}</button>
            </form>

            <a class="forget-link" href="{{ route('admin.forget_password') }}">
                {{ __('Forget Password or Username?') }}
            </a>
        </div>
    </div>
    {{-- login form end --}}


    {{-- jQuery --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    {{-- popper js --}}
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>

    {{-- bootstrap js --}}
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
</body>

</html>
