@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")

@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->project_page_title : __('Projects') }}
@endsection

@section('metaKeywords')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_keywords_projects }}
    @endif
@endsection

@section('metaDescription')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_description_projects }}
    @endif
@endsection

@section('content')
    @includeIf('frontend.partials.breadcrumb', [
        'breadcrumb' => $bgImg->breadcrumb,
        'title' => !empty($pageHeading) ? $pageHeading->project_page_title : __('Projects'),
        'subtitle' => __('Projects'),
    ])
    <section class="rafa-projects-page container">
        <form class="rafa-project-search" action="{{ route('frontend.projects') }}" method="GET">
            <div>
                <label for="project-title">{{ __('Search By Title') }}</label>
                <input id="project-title" type="search" name="title" class="form-control" value="{{ request()->input('title') }}">
            </div>
            <div>
                <label for="project-location">{{ __('Location') }}</label>
                <input id="project-location" type="search" name="location" class="form-control" value="{{ request()->input('location') }}">
            </div>
            <div>
                <label for="project-sort">{{ __('Sort By') }}</label>
                <select id="project-sort" class="form-select" name="sort">
                    @foreach (['new' => __('Newest'), 'old' => __('Oldest'), 'high-to-low' => __('High to Low'), 'low-to-high' => __('Low to High')] as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'new') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="rafa-button rafa-button-primary" type="submit">{{ __('Search') }}</button>
        </form>

        @if ($projects->isEmpty())
            <div class="rafa-project-empty">
                <h2>{{ __('No Projects Found') }}</h2>
                <div class="rafa-project-empty-actions">
                    @if (request()->filled('title') || request()->filled('location'))
                        <a class="rafa-button" href="{{ route('frontend.projects') }}">{{ __('Reset filters') }}</a>
                    @endif
                    <a class="rafa-button rafa-button-primary" href="{{ route('frontend.properties') }}">{{ __('Browse properties') }}</a>
                    <a class="rafa-button" href="{{ route('contact') }}">{{ __('Discuss my project') }}</a>
                </div>
            </div>
        @else
            @php
                $projectOwner = $projects->contains(fn ($project) => $project->vendor_id == 0)
                    ? \App\Models\Admin::whereNull('role_id')->first()
                    : null;
            @endphp
            <div class="row g-4">
                @foreach ($projects as $project)
                    <div class="col-md-6 col-xl-4">
                        <article class="product-default rafa-listing-card">
                            <a class="rafa-listing-photo" aria-label="{{ $project->title }}"
                                href="{{ route('frontend.projects.details', ['slug' => $project->slug]) }}">
                                @if ($project->featured_image)
                                    <img src="{{ asset('assets/img/project/featured/' . $project->featured_image) }}" alt="" loading="lazy" decoding="async">
                                @endif
                            </a>
                            <span class="label">{{ $project->status == 1 ? __('Complete') : __('Under Construction') }}</span>
                            <div class="product-details">
                                <h2 class="product-title"><a href="{{ route('frontend.projects.details', ['slug' => $project->slug]) }}">{{ $project->title }}</a></h2>
                                <p>{{ $project->address }}</p>
                                @if (filled($project->min_price))
                                    <p class="new-price">{{ symbolPrice($project->min_price) }}@if (filled($project->max_price)) ? {{ symbolPrice($project->max_price) }}@endif</p>
                                @endif
                                @if ($project->agent)
                                    <a href="{{ route('frontend.agent.details', ['username' => $project->agent->username]) }}">{{ $project->agent->username }}</a>
                                @elseif ($project->vendor)
                                    <a href="{{ route('frontend.vendor.details', ['username' => $project->vendor->username]) }}">{{ $project->vendor->username }}</a>
                                @elseif ($project->vendor_id == 0 && $projectOwner)
                                    <a href="{{ route('frontend.vendor.details', ['username' => $projectOwner->username, 'admin' => 'true']) }}">{{ $projectOwner->username }}</a>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="pagination justify-content-center">{{ $projects->withQueryString()->links() }}</div>
        @endif

        @if (!empty(showAd(3)))
            <div class="text-center mt-4">{!! showAd(3) !!}</div>
        @endif
    </section>
@endsection
