{{-- $home, $saved --}}
<article class="saved-home {{ $home->url ? '' : 'is-offline' }}" data-home data-price="{{ $home->price }}" data-area="{{ $home->area }}"
    @if ($saved) data-add="{{ route('addto.wishlist', $home->id) }}" @endif>
    <div class="saved-photo">
        <img src="{{ $home->image }}" alt="" width="400" height="300" loading="lazy" decoding="async">
        <span class="saved-purpose">{{ $home->url ? $home->purpose : __('No longer online') }}</span>
    </div>
    <div class="saved-name">
        <h3>
            @if ($home->url)
                <a href="{{ $home->url }}">{{ $home->title }}</a>
            @else
                {{ $home->title }}
            @endif
        </h3>
        <p>{{ $home->city }}</p>
    </div>
    <dl class="saved-facts">
        <div class="is-price"><dt>{{ __('Price') }}</dt><dd>{{ $home->priceText }}</dd></div>
        <div><dt>{{ __('Area') }}</dt><dd>{{ $home->areaText ?? '–' }}</dd></div>
        <div class="is-compared"><dt>{{ __('Price per m²') }}</dt><dd>{{ $home->perAreaText ?? '–' }}</dd></div>
        <div class="{{ $home->beds ? '' : 'is-empty' }}"><dt>{{ __('Beds') }}</dt><dd>{{ $home->beds ?: '–' }}</dd></div>
        <div class="{{ $home->baths ? '' : 'is-empty' }}"><dt>{{ __('Baths') }}</dt><dd>{{ $home->baths ?: '–' }}</dd></div>
    </dl>
    @if ($saved)
        <a class="saved-heart is-saved" href="{{ route('remove.wishlist', $home->id) }}" data-remove title="{{ __('Remove') }}"
            aria-label="{{ __('Remove from favorites') }} : {{ $home->title }}"><i class="fas fa-heart" aria-hidden="true"></i></a>
    @else
        <a class="saved-heart" href="{{ route('addto.wishlist', $home->id) }}" title="{{ __('Save') }}"
            aria-label="{{ __('Save to favorites') }} : {{ $home->title }}"><i class="far fa-heart" aria-hidden="true"></i></a>
    @endif
</article>
