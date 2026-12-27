@php
    $slug = $property->slug ?? $property->propertyContent->slug;
    $title = $property->title ?? $property->propertyContent->title;
    $cityName = $property->city?->getContent($property->language_id)?->name;
    $signedIn = Auth::guard('web')->check();
    $isSaved = $signedIn && checkWishList($property->id, Auth::guard('web')->id());
    $facts = array_filter([
        $property->area ? $property->area . "\u{00A0}" . \App\Support\MoroccoMarket::areaUnit() : null,
        $property->type === 'residential' && $property->beds ? trans_choice(':count bedroom|:count bedrooms', $property->beds, ['count' => $property->beds]) : null,
        $property->type === 'residential' && $property->bath ? trans_choice(':count bathroom|:count bathrooms', $property->bath, ['count' => $property->bath]) : null,
    ]);
@endphp
<article class="rafa-front-listing">
    <div class="rafa-front-photo">
        <img src="{{ asset('assets/img/property/featureds/' . $property->featured_image) }}" alt="" width="800" height="600" loading="lazy" decoding="async">
        <span>{{ __(match ($property->purpose) { 'sale' => 'For Sale', 'rent' => 'For Rent', default => ucfirst($property->purpose ?? '') }) }}</span>
    </div>
    <div class="rafa-front-details">
        <h3><a href="{{ route('frontend.property.details', ['slug' => $slug]) }}">{{ $title }}</a></h3>
        <p>{{ $cityName ?: ($property->address ?? $property->propertyContent?->address) }}</p>
        <ul role="list">
            @foreach ($facts as $fact)
                <li>{{ $fact }}</li>
            @endforeach
        </ul>
        <strong>{{ $property->price > 0 ? \App\Support\DashboardOverview::money($property->price) : __('Negotiable') }}</strong>
    </div>
    <a class="rafa-front-heart {{ $isSaved ? 'is-saved' : '' }}" @if ($signedIn) data-save @endif
        href="{{ route($isSaved ? 'remove.wishlist' : 'addto.wishlist', $property->id) }}"
        data-add="{{ route('addto.wishlist', $property->id) }}" data-remove="{{ route('remove.wishlist', $property->id) }}"
        data-label-add="{{ __('Save to favorites') }} : {{ $title }}" data-label-remove="{{ __('Remove from favorites') }} : {{ $title }}"
        aria-label="{{ $isSaved ? __('Remove from favorites') : __('Save to favorites') }} : {{ $title }}">
        <svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true"><path d="M12 20.3 4.2 12.6a5 5 0 0 1 7-7.1l.8.7.8-.7a5 5 0 0 1 7 7.1z" /></svg>
    </a>
</article>
