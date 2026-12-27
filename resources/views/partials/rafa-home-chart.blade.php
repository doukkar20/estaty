{{-- $id, $title, $total --}}
<section class="rafa-block rafa-chart" aria-labelledby="{{ $id }}-title">
    <header class="rafa-block-head">
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <p><strong>{{ $total }}</strong> {{ __('in :year', ['year' => date('Y')]) }}</p>
    </header>
    <div class="chart-container"><canvas id="{{ $id }}"></canvas></div>
    <p class="rafa-chart-empty" hidden>{{ __('No activity yet this year. New activity will appear here.') }}</p>
</section>
