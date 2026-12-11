@php
    $propertyFirst = $propertyFirst ?? false;
    $heroProperty = $propertyFirst ? $properties->first(fn ($property) => filled($property->featured_image)) : null;
@endphp
<section @class(['rafa-discovery', 'rafa-discovery-property-first' => $propertyFirst]) aria-labelledby="discovery-title">
    <div class="container">
        <div class="rafa-discovery-grid">
            <div class="rafa-discovery-copy">
                @unless ($propertyFirst)
                    <span class="rafa-kicker">{{ __('Your next address in Morocco') }}</span>
                @endunless
                <h1 id="discovery-title">{{ $heroStatic->title ?? __('Find a place to call home.') }}</h1>
                <p>{{ __('Rent, buy or publish a property. Start with the city that matters to you.') }}</p>
                @unless ($propertyFirst)
                    <div class="rafa-discovery-links">
                        <a href="{{ route('frontend.properties', ['purpose' => 'sale']) }}">{{ __('I want to buy') }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        <a href="{{ route('frontend.properties', ['purpose' => 'rent']) }}">{{ __('I want to rent') }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                @endunless
            </div>
            <div class="rafa-discovery-photo">
                <img src="{{ $heroProperty ? asset('assets/img/property/featureds/' . $heroProperty->featured_image) : asset('assets/img/hero/static/' . $heroImg) }}" alt="" fetchpriority="high">
                @unless ($propertyFirst)
                    <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ __('Across Morocco') }}</span>
                @endunless
            </div>
        </div>
        <div class="rafa-search-panel">
            <ul class="nav rafa-purpose-tabs" role="tablist" aria-label="{{ __('Property purpose') }}">
                @foreach (['rent' => __('Rent'), 'sale' => __('Buy')] as $purpose => $label)
                    <li role="presentation"><button class="nav-link {{ $loop->first ? 'active' : '' }}" id="{{ $purpose }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $purpose }}" type="button" role="tab" aria-controls="{{ $purpose }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button></li>
                @endforeach
            </ul>
            <div class="tab-content">
                @foreach (['rent', 'sale'] as $purpose)
                    <div class="tab-pane fade {{ $loop->first ? 'active show' : '' }}" id="{{ $purpose }}" role="tabpanel" aria-labelledby="{{ $purpose }}-tab">
                        <form action="{{ route('frontend.properties') }}" method="get" class="rafa-simple-search">
                            <input type="hidden" name="purpose" value="{{ $purpose }}">
                            <div>
                                <label for="{{ $purpose }}-city">{{ __('Where are you looking?') }}</label>
                                <select id="{{ $purpose }}-city" name="city" class="form-control select2" aria-label="{{ __('City / Commune') }}">
                                    <option value="all">{{ __('All Moroccan cities') }}</option>
                                    @foreach ($all_cities as $city)
                                        @if ($city->cityContent)
                                            <option value="{{ $city->cityContent->name }}">{{ $city->cityContent->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="{{ $purpose }}-category">{{ __('What kind of property?') }}</label>
                                <select id="{{ $purpose }}-category" name="category" class="form-control select2">
                                    <option value="all">{{ __('All property categories') }}</option>
                                    @foreach ($all_proeprty_categories as $category)
                                        @if ($category->categoryContent)
                                            <option value="{{ $category->categoryContent->slug }}">{{ $category->categoryContent->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="rafa-button rafa-button-primary"><i class="fas fa-search" aria-hidden="true"></i> {{ __('Find my property') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>
            <p class="rafa-search-hint"><i class="fas fa-sliders-h" aria-hidden="true"></i> {{ __('More filters, including budget and surface area, are available in the results.') }}</p>
        </div>
    </div>
</section>
@unless ($propertyFirst)
    @include('frontend.partials.discovery-pathways')
@endunless
