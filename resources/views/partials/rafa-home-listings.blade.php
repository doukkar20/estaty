{{-- $listings, $url, $createUrl, $editRoute --}}
<section class="rafa-block" aria-labelledby="rafa-listings-title">
    <header class="rafa-block-head">
        <h2 id="rafa-listings-title">{{ __('Recent listings') }}</h2>
        @if ($listings->isNotEmpty())
            <a href="{{ $url }}">{{ __('Manage my listings') }}</a>
        @endif
    </header>
    @forelse ($listings as $listing)
        <div class="rafa-listing">
            <img src="{{ $listing->image }}" alt="" width="72" height="56" loading="lazy">
            <div class="rafa-listing-text">
                <a href="{{ route($editRoute, $listing->id) }}">{{ $listing->title }}</a>
                <span>{{ $listing->city }}</span>
            </div>
            <span class="rafa-listing-price">{{ $listing->price }}</span>
            <span class="rafa-state rafa-state-{{ $listing->approval }}">
                {{ [0 => __('Pending'), 1 => __('Approved'), 2 => __('Rejected')][$listing->approval] ?? __('Pending') }}
            </span>
        </div>
    @empty
        <div class="rafa-block-empty">
            <p>{{ __('Your first listing starts here. Use recent photos, the correct commune, a price in DH and a surface area in m².') }}</p>
            <a class="btn btn-primary" href="{{ $createUrl }}">{{ __('Publish a property') }}</a>
        </div>
    @endforelse
</section>
