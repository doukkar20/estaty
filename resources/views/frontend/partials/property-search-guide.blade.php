<section class="rafa-home-guide container" aria-labelledby="home-guide-title">
    <h2 id="home-guide-title">{{ __('How it works') }}</h2>
    <ol class="rafa-home-guide-steps" role="list">
        <li><span aria-hidden="true">1</span><h3>{{ __('Refine your search') }}</h3>
            <p>{{ __('Choose a city, a budget and a property type.') }}</p></li>
        <li><span aria-hidden="true">2</span><h3>{{ __('Compare listings') }}</h3>
            <p>{{ __('Browse the photos, prices and property details.') }}</p></li>
        <li><span aria-hidden="true">3</span><h3>{{ __('Contact the advertiser') }}</h3>
            <p>{{ __('Ask questions or request a viewing.') }}</p></li>
    </ol>
    <a class="rafa-button rafa-button-primary" href="{{ route('frontend.properties') }}">{{ __('Browse properties') }}</a>
</section>
