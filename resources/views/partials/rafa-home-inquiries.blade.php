{{-- $inquiries, $url --}}
<section class="rafa-block" aria-labelledby="rafa-inquiries-title">
    <header class="rafa-block-head">
        <h2 id="rafa-inquiries-title">{{ __('Latest inquiries') }}</h2>
        @if ($inquiries->isNotEmpty())
            <a href="{{ $url }}">{{ __('Read inquiries') }}</a>
        @endif
    </header>
    @forelse ($inquiries as $inquiry)
        <a class="rafa-inquiry" href="{{ $url }}">
            <span class="rafa-inquiry-top"><strong>{{ $inquiry->name }}</strong><time>{{ $inquiry->age }}</time></span>
            <span class="rafa-inquiry-text">{{ $inquiry->message }}</span>
            @if ($inquiry->listing)
                <span class="rafa-inquiry-listing">{{ $inquiry->listing }}</span>
            @endif
        </a>
    @empty
        <p class="rafa-block-empty">{{ __('No inquiries yet. Messages sent from your listings will arrive here.') }}</p>
    @endforelse
</section>
