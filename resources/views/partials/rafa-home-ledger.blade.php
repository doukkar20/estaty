{{-- $entries: [label, value, url] --}}
<nav class="rafa-ledger" aria-label="{{ __('Overview') }}">
    @foreach ($entries as [$label, $value, $url])
        <a href="{{ $url }}"><span>{{ $label }}</span><strong>{{ number_format($value, 0, ',', "\u{202F}") }}</strong></a>
    @endforeach
</nav>
