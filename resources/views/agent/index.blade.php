@extends('agent.layout')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-overview.css') }}?v=20261227">
@endsection

@section('content')
    @php
        $listingsUrl = route('agent.property_management.properties', ['language' => $defaultLang->code]);
        $createUrl = route('agent.property_management.create_property');
        $entries = [
            [__('Properties'), $totalProperties, $listingsUrl],
            [__('Projects'), $totalProjects, route('agent.project_management.projects', ['language' => $defaultLang->code])],
        ];
    @endphp
    <div class="rafa-home">
        @include('partials.rafa-home-hero', [
            'name' => Auth::guard('agent')->user()->username,
            'active' => $activeListings,
            'pending' => $pendingListings,
            'counts' => $listingsByMonth,
            'createUrl' => $createUrl,
        ])
        <div class="rafa-home-split">
            @include('partials.rafa-home-listings', [
                'listings' => $recentListings,
                'url' => $listingsUrl,
                'createUrl' => $createUrl,
                'editRoute' => 'agent.property_management.edit',
            ])
            @include('partials.rafa-home-inquiries', ['url' => route('agent.property_message.index')])
        </div>

        <div class="rafa-home-charts">
            @include('partials.rafa-home-chart', [
                'id' => 'projectChart',
                'title' => __('Monthly Projects Post'),
                'total' => array_sum($totalProjectsArr),
            ])
        </div>

        @include('partials.rafa-home-ledger', ['entries' => $entries])
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/chart.min.js') }}"></script>
    <script>
        const monthArr = @json($monthArr);
        const totalProjectsArr = @json($totalProjectsArr);
    </script>
    <script src="{{ asset('assets/js/vendor-chart-init.js') }}?v=20261227"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/rafa-overview.js') }}?v=20261227"></script>
@endsection
