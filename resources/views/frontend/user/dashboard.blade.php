@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ __('Dashboard') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', [
            'title' => __('Hello, :name', ['name' => $authUser->name ?: $authUser->username]),
            'lead' => $homes->isEmpty()
                ? __('Save the homes you like and find them here.')
                : trans_choice('You have saved :count home.|You have saved :count homes.', $homes->count(), ['count' => $homes->count()]),
            'actionUrl' => route('frontend.properties'),
            'actionLabel' => __('Explore properties'),
        ])
        <div class="container account-body">
            <section aria-labelledby="saved-title">
                <div class="account-heading">
                    <h2 id="saved-title" tabindex="-1">{{ __('Saved homes') }}</h2>
                    @if ($homes->isNotEmpty())
                        <a class="account-link" href="{{ route('user.wishlist') }}">{{ __('See all and compare') }}</a>
                    @endif
                </div>
                <div class="saved-homes" data-homes>
                    @foreach ($homes->take(3) as $home)
                        @include('frontend.user.partials.home-card', ['saved' => true])
                    @endforeach
                </div>
                @include('frontend.user.partials.empty-homes')
            </section>

            <div class="account-split">
                @include('frontend.user.partials.profile-house')
                @if (!is_null($tickets))
                    <section class="account-panel" aria-labelledby="tickets-title">
                        <div class="account-heading">
                            <h2 id="tickets-title">{{ __('Help requests') }}</h2>
                            <a class="account-link" href="{{ route('user.support_ticket.create') }}">{{ __('Ask a question') }}</a>
                        </div>
                        @forelse ($tickets as $ticket)
                            @include('frontend.user.partials.ticket-row')
                        @empty
                            <p>{{ __('A question about a listing or a visit? Our team answers here.') }}</p>
                        @endforelse
                    </section>
                @endif
            </div>

            @if ($suggestions->isNotEmpty())
                <section aria-labelledby="suggestions-title">
                    <div class="account-heading">
                        <h2 id="suggestions-title">{{ $homes->isEmpty() ? __('Latest homes') : __('New in your cities') }}</h2>
                        <a class="account-link" href="{{ route('frontend.properties') }}">{{ __('See all listings') }}</a>
                    </div>
                    <div class="saved-homes">
                        @foreach ($suggestions as $home)
                            @include('frontend.user.partials.home-card', ['saved' => false])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-flip.min.js') }}"></script>
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
