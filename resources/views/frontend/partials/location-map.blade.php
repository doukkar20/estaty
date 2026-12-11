@php
    $latitude = $location->latitude;
    $longitude = $location->longitude;
    $hasPoint = is_numeric($latitude) && is_numeric($longitude)
        && abs((float) $latitude) <= 90 && abs((float) $longitude) <= 180
        && ((float) $latitude !== 0.0 || (float) $longitude !== 0.0);
    $mapQuery = $hasPoint ? (float) $latitude . ',' . (float) $longitude : trim($location->address ?? '');
@endphp

@if (filled($mapQuery) && ($hasPoint || empty($requireCoordinates)))
    <section class="rafa-location-map">
        <div class="rafa-location-heading">
            <h3>{{ __('Location') }}</h3>
            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($mapQuery) }}"
                target="_blank" rel="noopener">{{ __('Open in Google Maps') }}</a>
        </div>
        @if ($hasPoint)
            <iframe src="https://maps.google.com/maps?q={{ rawurlencode($mapQuery) }}&amp;z=14&amp;output=embed"
                title="{{ __('Location') }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        @else
            <p>{{ $location->address }}</p>
        @endif
    </section>
@endif
