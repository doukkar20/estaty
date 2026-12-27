{{-- $title, optional $lead, $actionUrl and $actionLabel --}}
@php
    $links = [
        ['user.dashboard', __('Dashboard'), 'user.dashboard'],
        ['user.wishlist', __('My Wishlists'), 'user.wishlist'],
        ['user.support_ticket', __('Support Tickets'), 'user.support_ticket*'],
        ['user.edit_profile', __('My profile'), 'user.edit_profile'],
        ['user.change_password', __('Password'), 'user.change_password'],
    ];
@endphp
<header class="account-header">
    <div class="container">
        <div class="account-title">
            <div>
                <h1>{{ $title }}</h1>
                @isset($lead)
                    <p>{{ $lead }}</p>
                @endisset
            </div>
            @isset($actionUrl)
                <a class="rafa-button rafa-button-primary" href="{{ $actionUrl }}">{{ $actionLabel }}</a>
            @endisset
        </div>
        <nav class="account-nav" aria-label="{{ __('My account') }}">
            @foreach ($links as [$route, $label, $pattern])
                <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="account-logout" href="{{ route('user.logout') }}">{{ __('Logout') }}</a>
        </nav>
    </div>
</header>
