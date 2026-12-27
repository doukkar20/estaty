@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->wishlist_page_title : __('Wishlist') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', ['title' => __('My Wishlists')])
        <div class="container account-body">
            <section aria-labelledby="saved-title">
                <h2 id="saved-title" class="visually-hidden" tabindex="-1">{{ __('Saved homes') }}</h2>
                @if ($homes->count() > 1)
                    <div class="saved-tools" data-tools>
                        <div class="saved-view" role="group" aria-label="{{ __('Display') }}">
                            <button type="button" data-view="photos" aria-pressed="true">{{ __('Photos') }}</button>
                            <button type="button" data-view="compare" aria-pressed="false">{{ __('Compare') }}</button>
                        </div>
                        <label class="saved-sort">
                            <span>{{ __('Sort by') }}</span>
                            <select data-sort>
                                <option value="recent">{{ __('Recently saved') }}</option>
                                <option value="price">{{ __('Lowest price') }}</option>
                                <option value="area">{{ __('Largest area') }}</option>
                            </select>
                        </label>
                    </div>
                @endif
                <div class="saved-homes" data-homes>
                    @foreach ($homes as $home)
                        @include('frontend.user.partials.home-card', ['saved' => true])
                    @endforeach
                </div>
                @include('frontend.user.partials.empty-homes')
            </section>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-flip.min.js') }}"></script>
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
