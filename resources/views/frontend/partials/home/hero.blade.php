@php
    $landmarks = $cityListings->filter(fn ($city) => $city->landmark_photo)->values();
    $otherCities = $cityListings->reject(fn ($city) => $city->landmark_photo)->filter(fn ($city) => $city->total > 0);
@endphp
<section class="rafa-front-hero" aria-labelledby="discovery-title">
    <div class="container">
        <div class="rafa-front-intro">
            <h1 id="discovery-title">{{ $heroStatic->title ?? __('Find a place to call home.') }}</h1>
            <p>{{ __('Rent, buy or publish a property. Start with the city that matters to you.') }}</p>
        </div>

        <form class="rafa-front-search" action="{{ route('frontend.properties') }}" method="get">
            <fieldset class="rafa-front-purpose">
                <legend class="visually-hidden">{{ __('Property purpose') }}</legend>
                @foreach (['rent' => __('Rent'), 'sale' => __('Buy')] as $purpose => $label)
                    <input type="radio" name="purpose" value="{{ $purpose }}" id="purpose-{{ $purpose }}" @checked($loop->first)>
                    <label for="purpose-{{ $purpose }}">{{ $label }}</label>
                @endforeach
            </fieldset>
            <div>
                <label for="home-city">{{ __('Where are you looking?') }}</label>
                <select id="home-city" name="city" class="form-control select2">
                    <option value="all">{{ __('All Moroccan cities') }}</option>
                    @foreach ($all_cities as $city)
                        @if ($city->cityContent)
                            <option value="{{ $city->cityContent->name }}">{{ $city->cityContent->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div>
                <label for="home-category">{{ __('What kind of property?') }}</label>
                <select id="home-category" name="category" class="form-control select2">
                    <option value="all">{{ __('All property categories') }}</option>
                    @foreach ($all_proeprty_categories as $category)
                        @if ($category->categoryContent)
                            <option value="{{ $category->categoryContent->slug }}">{{ $category->categoryContent->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rafa-button rafa-button-primary">{{ __('Find my property') }}</button>
        </form>

        @if ($landmarks->isNotEmpty())
            <h2 class="visually-hidden">{{ __('Browse by city') }}</h2>
            <ul class="rafa-arcade" role="list" data-arcade>
                @foreach ($landmarks as $city)
                    <li @class(['is-open' => $loop->first])>
                        <a href="{{ route('frontend.properties', ['city' => $city->name]) }}">
                            <span class="rafa-arch"><img src="{{ asset($city->image_path) }}" alt="" width="800" height="1200"
                                decoding="async" @if ($loop->first) fetchpriority="high" @endif></span>
                            <strong>{{ $city->name }}</strong>
                            @if ($city->total > 0)
                                <small>{{ trans_choice(':count listing|:count listings', $city->total, ['count' => $city->total]) }}</small>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
            <script>
                /* Hold the arches closed until the opening runs; released after 2.5s if a script fails. */
                (function (arcade) {
                    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    try { if (sessionStorage.getItem('rafa-arcade')) return; } catch (error) { return; }
                    arcade.classList.add('is-waiting');
                    setTimeout(function () { arcade.classList.remove('is-waiting'); }, 2500);
                }(document.querySelector('[data-arcade]')));
            </script>
        @endif
        @if ($otherCities->isNotEmpty())
            <p class="rafa-front-cities">{{ __('Other cities:') }}
                @foreach ($otherCities as $city)
                    <a href="{{ route('frontend.properties', ['city' => $city->name]) }}">{{ $city->name }}</a>
                @endforeach
            </p>
        @endif
    </div>
</section>
