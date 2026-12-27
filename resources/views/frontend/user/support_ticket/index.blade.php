@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->support_ticket_page_title : __('Support Tickets') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', [
            'title' => __('Help requests'),
            'actionUrl' => route('user.support_ticket.create'),
            'actionLabel' => __('Ask a question'),
        ])
        <div class="container account-body">
            <section class="account-panel">
                @forelse ($collection as $ticket)
                    @include('frontend.user.partials.ticket-row')
                @empty
                    <p>{{ __('A question about a listing or a visit? Our team answers here.') }}</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
