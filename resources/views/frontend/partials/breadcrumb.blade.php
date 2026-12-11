<div class="rafa-interior-heading">
    <div class="container">
        <nav aria-label="{{ __('Navigation') }}">
            <a href="{{ route('index') }}">{{ __('Home') }}</a>
            @if (filled($subtitle ?? null) && $subtitle !== ($title ?? null))
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $subtitle }}</span>
            @endif
        </nav>
        <h1>{{ $title ?? '' }}</h1>
    </div>
</div>
