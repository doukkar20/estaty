@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")

@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->about_us_title : __('About Us') }}
@endsection

@section('metaKeywords')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_keywords_about_page }}
    @endif
@endsection

@section('metaDescription')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_description_about_page }}
    @endif
@endsection

@section('content')
    @includeIf('frontend.partials.breadcrumb', [
        'breadcrumb' => $bgImg->breadcrumb,
        'title' => !empty($pageHeading) ? $pageHeading->about_us_title : __('About Us'),
        'subtitle' => __('About Us'),
    ])

    @if ($secInfo->about_section_status == 1)
        @include('frontend.partials.agency-introduction')
    @endif

    @if ($secInfo->work_process_section_status == 1)
        @include('frontend.partials.property-search-guide')
    @endif

    @if (!empty(showAd(3)))
        <div class="text-center mt-4">
            {!! showAd(3) !!}
        </div>
        {{-- Spacer --}}
        <div class="pb-100"></div>
    @endif

@endsection
