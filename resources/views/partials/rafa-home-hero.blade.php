{{-- $name, $active, $pending, $counts, $createUrl --}}
<section class="rafa-home-hero" aria-labelledby="rafa-home-title">
    <div class="rafa-home-lead">
        <h1 id="rafa-home-title">{{ __('Hello, :name', ['name' => $name]) }}</h1>
        <p class="rafa-home-status" data-rafa-status>
            <span>{{ trans_choice(':count listing online|:count listings online', $active, ['count' => $active]) }}</span>
            @if ($pending > 0)
                <span class="is-pending">{{ trans_choice(':count awaiting approval|:count awaiting approval', $pending, ['count' => $pending]) }}</span>
            @endif
        </p>
        <a class="rafa-home-action" href="{{ $createUrl }}">
            <i class="fas fa-plus" aria-hidden="true"></i> {{ __('Publish a property') }}
        </a>
    </div>
    @include('partials.rafa-street', ['counts' => $counts])
</section>
