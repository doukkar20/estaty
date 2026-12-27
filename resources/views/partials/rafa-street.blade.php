{{-- The year as a street: one building per month, one lit window per listing. --}}
@php
    $peak = max($counts);
    $unit = 1;
    foreach ([1, 2, 5, 10, 20, 50, 100, 200, 500, 1000, 2000, 5000, 10000] as $step) {
        $unit = $step;
        if (ceil($peak / $step) <= 18) {
            break;
        }
    }
    $shortMonths = \App\Support\DashboardOverview::monthNames();
    $longMonths = \App\Support\DashboardOverview::monthNames('MMMM');
    $currentMonth = (int) now()->month;
@endphp
<figure class="rafa-street {{ ceil($peak / $unit) <= 9 ? 'is-low' : '' }}" data-rafa-street>
    <div class="rafa-street-row" aria-hidden="true">
        @foreach ($counts as $index => $count)
            @php
                $month = $index + 1;
                $lit = (int) ceil($count / $unit);
                $windows = (int) ceil($lit / 3) * 3;
            @endphp
            <div class="rafa-lot {{ $month === $currentMonth ? 'is-current' : '' }} {{ $month > $currentMonth ? 'is-ahead' : '' }}">
                <span class="rafa-lot-count">{{ $month > $currentMonth ? '' : $count }}</span>
                <div class="rafa-lot-plot">
                    @if ($count > 0)
                        <div class="rafa-building">
                            <div class="rafa-windows">
                                @for ($window = 0; $window < $windows; $window++)
                                    <i class="{{ $window < $lit ? 'is-lit' : '' }}"></i>
                                @endfor
                            </div>
                            <b class="rafa-door"></b>
                        </div>
                    @endif
                </div>
                <span class="rafa-lot-month">{{ $shortMonths[$index] }}</span>
            </div>
        @endforeach
    </div>
    <figcaption>
        {{ __('Listings added in :year.', ['year' => date('Y')]) }}
        {{ $unit === 1 ? __('Each lit window is one listing.') : __('Each lit window is up to :count listings.', ['count' => $unit]) }}
    </figcaption>
    <table class="sr-only">
        <caption>{{ __('Listings added in :year.', ['year' => date('Y')]) }}</caption>
        <tbody>
            @foreach ($counts as $index => $count)
                @if ($index < $currentMonth)
                    <tr><th scope="row">{{ $longMonths[$index] }}</th><td>{{ $count }}</td></tr>
                @endif
            @endforeach
        </tbody>
    </table>
</figure>
