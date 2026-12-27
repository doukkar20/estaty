<section class="rafa-home-about container" aria-labelledby="home-about-title">
    <div class="rafa-home-about-panel rafa-home-team-panel">
        <div class="rafa-home-about-copy">
            <h2 id="home-about-title">{{ __('Your real estate project in Morocco') }}</h2>
            <p>{{ __('Looking to buy, rent or publish a listing? Browse available properties or contact us to discuss your plans.') }}</p>
            <a class="rafa-button rafa-button-primary" href="{{ route('contact') }}">{{ __('Discuss my project') }}</a>
        </div>
        <div class="rafa-home-team">
            <h3>{{ __('Meet the team') }}</h3>
            <div class="rafa-team-portraits">
                <figure>
                    <img src="{{ asset('assets/img/rafa-team-owner.webp') }}" alt=""
                        width="640" height="800" loading="lazy" decoding="async">
                    <figcaption>
                        <strong>{{ __('Owner') }}</strong>
                        <span>RAFAIMMOBILIER</span>
                    </figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('assets/img/rafa-team-nouhaila-studio.webp') }}" alt=""
                        width="1254" height="1254" loading="lazy" decoding="async" style="object-position: 63% center">
                    <figcaption>
                        <strong>Nouhaila</strong>
                        <span>{{ __('Real estate agent') }}</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
