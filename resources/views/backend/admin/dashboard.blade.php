@extends('backend.layout')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-overview.css') }}?v=20261227">
@endsection

@section('content')
    @php
        $isOwner = is_null($roleInfo);
        $permissions = (array) json_decode($roleInfo?->permissions ?? '[]', true);
        $can = fn ($permission) => $isOwner || in_array($permission, $permissions, true);
        $canViewPayments = $can('Total Earning');
        $canViewUsers = $can('User Management');
        $name = $authAdmin->first_name ?: $authAdmin->username;
        $listingsUrl = route('admin.property_management.properties', ['language' => $defaultLang->code]);
        $entries = collect([
            [$canViewUsers, __('Users'), $totalUser, route('admin.user_management.registered_users')],
            [$can('Vendors Management'), __('Vendors'), $vendors, route('admin.vendor_management.registered_vendor')],
            [$canViewUsers, __('Subscribers'), $totalSubscriber, route('admin.user_management.subscribers')],
            [$canViewPayments, __('Payment Logs'), $payment_log, route('admin.payment-log.index')],
            [$can('Blog Management'), __('Blog'), $totalBlog, route('admin.blog_management.blogs', ['language' => $defaultLang->code])],
        ])->filter(fn ($entry) => $entry[0])->map(fn ($entry) => array_slice($entry, 1));
    @endphp
    <div class="rafa-home">
        @if ($isOwner)
            @include('partials.rafa-home-hero', [
                'name' => $name,
                'active' => $activeListings,
                'pending' => $pendingListings,
                'counts' => $listingsByMonth,
                'createUrl' => route('admin.property_management.type'),
            ])

            <div class="rafa-home-split">
                <section class="rafa-block" id="rafa-approvals" aria-labelledby="rafa-approvals-title">
                    <header class="rafa-block-head">
                        <h2 id="rafa-approvals-title" tabindex="-1">{{ __('Listings to approve') }}</h2>
                        <a href="{{ $listingsUrl }}">{{ __('See all listings') }}</a>
                    </header>
                    @forelse ($approvalQueue as $listing)
                        <div class="rafa-listing" data-rafa-approval>
                            <img src="{{ $listing->image }}" alt="" width="72" height="56" loading="lazy">
                            <div class="rafa-listing-text">
                                <a href="{{ route('admin.property_management.edit', $listing->id) }}">{{ $listing->title }}</a>
                                <span>{{ collect([$listing->city, $listing->age])->filter()->implode(', ') }}</span>
                            </div>
                            <span class="rafa-listing-price">{{ $listing->price }}</span>
                            <form action="{{ route('admin.property_management.approve_status') }}" method="POST" data-rafa-approve>
                                @csrf
                                <input type="hidden" name="property" value="{{ $listing->id }}">
                                <input type="hidden" name="approve_status" value="1">
                                <button type="submit" class="btn btn-primary btn-sm" aria-label="{{ __('Approve') }} : {{ $listing->title }}">{{ __('Approve') }}</button>
                            </form>
                        </div>
                    @empty
                        <p class="rafa-block-empty">{{ __('Nothing to approve. New listings from professionals will appear here.') }}</p>
                    @endforelse
                </section>
                @include('partials.rafa-home-inquiries', ['url' => route('admin.property_message.index')])
            </div>
            <p class="sr-only" role="status" data-rafa-live data-approved="{{ __('Listing approved') }}"></p>
        @else
            <header class="rafa-home-plain">
                <h1>{{ __('Hello, :name', ['name' => $name]) }}</h1>
                <a class="btn btn-primary" href="{{ route('admin.edit_profile') }}">{{ __('Edit Profile') }}</a>
            </header>
        @endif

        @if ($canViewPayments || $canViewUsers)
            <div class="rafa-home-charts">
                @if ($canViewPayments)
                    @include('partials.rafa-home-chart', [
                        'id' => 'packagePurchaseChart',
                        'title' => __('Monthly Package Purchase'),
                        'total' => \App\Support\DashboardOverview::money(array_sum($packagePurchaseIncomesArr)),
                    ])
                @endif
                @if ($canViewUsers)
                    @include('partials.rafa-home-chart', [
                        'id' => 'userChart',
                        'title' => __('Month wise registered users'),
                        'total' => array_sum($totalUsersArr),
                    ])
                @endif
            </div>
        @endif

        @if ($entries->isNotEmpty())
            @include('partials.rafa-home-ledger', ['entries' => $entries])
        @elseif (!$canViewPayments)
            <p class="rafa-block-empty">{{ __('Open a section from the menu to start working.') }}</p>
        @endif
    </div>
@endsection

@section('script')
    @if ($canViewPayments || $canViewUsers)
        <script src="{{ asset('assets/js/chart.min.js') }}"></script>
        <script>
            const monthArr = @json($monthArr);
            const packagePurchaseIncomesArr = @json($canViewPayments ? $packagePurchaseIncomesArr : []);
            const totalUsersArr = @json($canViewUsers ? $totalUsersArr : []);
        </script>
        <script src="{{ asset('assets/js/chart-init.js') }}?v=20261227"></script>
    @endif
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/rafa-overview.js') }}?v=20261227"></script>
@endsection
