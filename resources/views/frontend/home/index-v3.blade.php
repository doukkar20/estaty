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

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-front.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-front">
    @include('frontend.partials.home.hero')

    @if ($secInfo->property_section_status == 1)
        <section class="rafa-home-listings container" aria-labelledby="home-listings-title">
            <div class="rafa-home-listings-heading">
                <h2 id="home-listings-title">{{ $propertySecInfo->title ?? __('Browse properties') }}</h2>
                <a class="rafa-button" href="{{ route('frontend.properties') }}">{{ __('Browse properties') }}</a>
            </div>
            @if ($properties->isEmpty())
                <p>{{ __('No Properties Found') }}</p>
            @else
                <div class="rafa-front-listings">
                    @foreach ($properties->take(5) as $property)
                        @include('frontend.partials.home.listing')
                    @endforeach
                </div>
            @endif
        </section>
    @endif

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
            <section class="rafa-front-types container" aria-labelledby="home-categories-title">
                <div>
                    <h2 id="home-categories-title">{{ $catgorySecInfo?->subtitle ?? __('Categories') }}</h2>
                    <ul role="list">
                        @foreach ($homeCategories as $content)
                            <li><a href="{{ route('frontend.properties', ['category' => $content->slug]) }}">{{ $content->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="rafa-front-publish">
                    <h2>{{ __('Publish a property') }}</h2>
                    <p>{{ __('Create your professional account, then add your listing.') }}</p>
                    <a class="rafa-button" href="{{ Auth::guard('vendor')->check() ? route('vendor.property_management.create_property') : route('vendor.signup') }}">{{ Auth::guard('vendor')->check() ? __('Publish a property') : __('Create a professional account') }}</a>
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
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/rafa-front.js') }}?v=20261228"></script>
@endsection
