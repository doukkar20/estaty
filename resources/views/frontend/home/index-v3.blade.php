@php
    $version = $basicInfo->theme_version;
@endphp
@extends('frontend.layouts.layout-v' . $version)
@section('pageHeading')
    {{ __('Home') }}
@endsection

@section('metaKeywords')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_keyword_home }}
    @endif
@endsection

@section('metaDescription')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_description_home }}
    @endif
@endsection

@section('content')

    @include('frontend.partials.discovery', ['propertyFirst' => true])

    @if ($secInfo->property_section_status == 1)
        <section class="rafa-home-listings container" aria-labelledby="home-listings-title">
            <div class="rafa-home-listings-heading">
                <h2 id="home-listings-title">{{ $propertySecInfo->title ?? __('Browse properties') }}</h2>
                <a class="rafa-button" href="{{ route('frontend.properties') }}">{{ __('Browse properties') }}</a>
            </div>
            <div class="row g-4">
                @forelse ($properties->take(6) as $property)
                    <x-property :property="$property" :animate="false" class="col-md-6 col-xl-4" />
                @empty
                    <div class="col-12">
                        <p>{{ __('No Properties Found') }}</p>
                    </div>
                @endforelse
            </div>
        </section>
    @endif

    @php
        $cityListings = $properties
            ->filter(fn ($property) => filled($property->featured_image))
            ->unique('city_id')
            ->map(fn ($property) => [
                'name' => $property->city?->getContent($property->language_id)?->name,
                'image' => $property->featured_image,
            ])
            ->filter(fn ($city) => filled($city['name']))
            ->take(4);
    @endphp
    @if ($cityListings->isNotEmpty())
        <section class="rafa-city-discovery container" aria-labelledby="city-discovery-title">
            <h2 id="city-discovery-title">{{ __('Browse by city') }}</h2>
            <div class="rafa-city-grid">
                @foreach ($cityListings as $city)
                    <a class="rafa-city-link" href="{{ route('frontend.properties', ['city' => $city['name']]) }}">
                        <img src="{{ asset('assets/img/property/featureds/' . $city['image']) }}"
                            alt="" loading="lazy" decoding="async">
                        <span>{{ $city['name'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @include('frontend.partials.discovery-pathways')

    @if ($secInfo->category_section_status == 1)
        @php
            $homeCategories = $property_categories
                ->pluck('categoryContent')
                ->filter(fn ($content) => filled($content?->name) && filled($content?->slug))
                ->sortBy(function ($content) {
                    $slug = \Illuminate\Support\Str::slug($content->slug . ' ' . $content->name);
                    return match (true) {
                        \Illuminate\Support\Str::contains($slug, ['appart', 'apartment']) => 10,
                        \Illuminate\Support\Str::contains($slug, ['maison', 'house']) => 20,
                        \Illuminate\Support\Str::contains($slug, 'villa') => 30,
                        \Illuminate\Support\Str::contains($slug, 'studio') => 40,
                        \Illuminate\Support\Str::contains($slug, ['penthouse', 'duplex']) => 50,
                        \Illuminate\Support\Str::contains($slug, ['etage', 'floor']) => 60,
                        \Illuminate\Support\Str::contains($slug, ['terrain', 'land']) => 70,
                        \Illuminate\Support\Str::contains($slug, ['immeuble', 'building', 'tower']) => 80,
                        \Illuminate\Support\Str::contains($slug, ['bureau', 'office', 'commerce', 'shop', 'store', 'warehouse', 'entrepot']) => 90,
                        \Illuminate\Support\Str::contains($slug, ['hotel', 'riad']) => 100,
                        default => 95,
                    };
                });
        @endphp
        @if ($homeCategories->isNotEmpty())
            <section class="rafa-home-categories container" aria-labelledby="home-categories-title">
                <div class="rafa-home-categories-panel">
                    <h2 id="home-categories-title">{{ $catgorySecInfo?->subtitle ?? __('Categories') }}</h2>
                    <ul class="rafa-category-links" role="list">
                        @foreach ($homeCategories as $content)
                            <li>
                                <a class="rafa-category-link" href="{{ route('frontend.properties', ['category' => $content->slug]) }}">{{ $content->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    @endif

    @if ($secInfo->about_section_status == 1)
        @include('frontend.partials.agency-introduction')
    @endif

    @if ($secInfo->work_process_section_status == 1)
        @include('frontend.partials.property-search-guide')
    @endif

    @if ($secInfo->project_section_status == 1 && $projects->isNotEmpty())
        <section class="rafa-home-listings container" aria-labelledby="home-projects-title">
            <div class="rafa-home-listings-heading">
                <h2 id="home-projects-title">{{ $projectInfo?->subtitle ?? __('Projects') }}</h2>
            </div>
            <div class="row g-4">
                @foreach ($projects as $project)
                    <div class="col-md-6 col-xl-4">
                        <article class="product-default rafa-listing-card">
                            <a class="rafa-listing-photo" aria-label="{{ $project->title }}"
                                href="{{ route('frontend.projects.details', ['slug' => $project->slug]) }}">
                                @if ($project->featured_image)
                                    <img src="{{ asset('assets/img/project/featured/' . $project->featured_image) }}"
                                        alt="" loading="lazy" decoding="async">
                                @endif
                            </a>
                            <span class="label">{{ $project->status == 1 ? __('Complete') : __('Under Construction') }}</span>
                            <div class="product-details">
                                <h3 class="product-title">
                                    <a href="{{ route('frontend.projects.details', ['slug' => $project->slug]) }}">{{ $project->title }}</a>
                                </h3>
                                @if (filled($project->address))
                                    <p class="product-location mb-0">{{ $project->address }}</p>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
