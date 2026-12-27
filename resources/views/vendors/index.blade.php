@extends('vendors.layout')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-overview.css') }}?v=20261227">
@endsection

@section('content')
    @php
        $listingsUrl = route('vendor.property_management.properties', ['language' => $defaultLang->code]);
        $createUrl = route('vendor.property_management.create_property');
        $entries = [
            [__('Agents'), $totalAgents, route('vendor.agent_management.index')],
            [__('Properties'), $totalProperties, $listingsUrl],
            [__('Projects'), $totalProjects, route('vendor.project_management.projects', ['language' => $defaultLang->code])],
        ];
        if ($support_status->support_ticket_status == 'active') {
            $entries[] = [__('Support Tickets'), $total_support_tickets, route('vendor.support_tickets')];
        }
        $entries[] = [__('Payment Logs'), $payment_logs, route('vendor.payment_log')];
    @endphp
    <div class="rafa-home">
        @include('partials.rafa-home-hero', [
            'name' => Auth::guard('vendor')->user()->username,
            'active' => $activeListings,
            'pending' => $pendingListings,
            'counts' => $listingsByMonth,
            'createUrl' => $createUrl,
        ])

        @if (Auth::guard('vendor')->user()->status == 0 && $admin_setting->vendor_admin_approval == 1)
            <div class="mt-2 mb-4">
                <div class="alert alert-danger text-dark">
                    {{ $admin_setting->admin_approval_notice != null ? $admin_setting->admin_approval_notice : __('Your account is not active yet.') }}
                </div>
            </div>
        @endif

        @php
            $vendor = Auth::guard('vendor')->user();
            $package = \App\Http\Helpers\VendorPermissionHelper::currentPackagePermission($vendor->id);
        @endphp

        @if (is_null($package))
            @php
                $pendingMemb = \App\Models\Membership::query()
                    ->where([['vendor_id', '=', $vendor->id], ['status', 0]])
                    ->whereYear('start_date', '<>', '9999')
                    ->orderBy('id', 'DESC')
                    ->first();
                $pendingPackage = isset($pendingMemb)
                    ? \App\Models\Package::query()->find($pendingMemb->package_id)
                    : null;
            @endphp

            @if ($pendingPackage)
                <div class="alert alert-warning text-dark">
                    {{ __('You have requested a package which needs an action (Approval / Rejection) by Admin. You will be notified via mail once an action is taken.') }}
                </div>
                <div class="alert alert-warning text-dark">
                    <strong>{{ __('Pending Package') . ':' }} </strong> {{ $pendingPackage->title }}
                    <span class="badge badge-secondary">{{ __($pendingPackage->term) }}</span>
                    <span class="badge badge-warning">{{ __('Decision Pending') }}</span>
                </div>
            @else
                <div class="alert alert-warning text-dark">
                    {{ __('Your membership is expired. Please purchase a new package / extend the current package.') }}
                </div>
            @endif
        @else
            <div class="rafa-plan">
                @if ($package_count >= 2 && $next_membership)
                    @if ($next_membership->status == 0)
                        <strong
                            class="text-danger">{{ __('You have requested a package which needs an action (Approval / Rejection) by Admin. You will be notified via mail once an action is taken.') }}</strong><br>
                    @elseif ($next_membership->status == 1)
                        <strong
                            class="text-danger">{{ __('You have another package to activate after the current package expires. You cannot purchase / extend any package, until the next package is activated') }}</strong><br>
                    @endif
                @endif
                <strong>{{ __('Current Package') . ':' }} </strong> {{ $current_package->title }}
                <span class="badge badge-secondary">{{ __($current_package->term) }}</span>
                @if ($current_membership->is_trial == 1)
                    ({{ __('Expire Date') . ':' }}
                    {{ Carbon\Carbon::parse($current_membership->expire_date)->translatedFormat('j F Y') }})
                    <span class="badge badge-primary">{{ __('Trial') }}</span>
                @else
                    ({{ __('Expire Date') . ':' }}
                    {{ $current_package->term === 'lifetime' ? __('Lifetime') : Carbon\Carbon::parse($current_membership->expire_date)->translatedFormat('j F Y') }})
                @endif
                @if ($package_count >= 2 && $next_package)
                    <div>
                        <strong>{{ __('Next Package To Activate') . ':' }} </strong> {{ $next_package->title }} <span
                            class="badge badge-secondary">{{ __($next_package->term) }}</span>
                        @if ($current_package->term != 'lifetime' && $current_membership->is_trial != 1)
                            (
                            {{ __('Activation Date') . ':' }}
                            {{ Carbon\Carbon::parse($next_membership->start_date)->translatedFormat('j F Y') }},
                            {{ __('Expire Date') . ':' }}
                            {{ $next_package->term === 'lifetime' ? __('Lifetime') : Carbon\Carbon::parse($next_membership->expire_date)->translatedFormat('j F Y') }})
                        @endif
                        @if ($next_membership->status == 0)
                            <span class="badge badge-warning">{{ __('Decision Pending') }}</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="rafa-home-split">
            @include('partials.rafa-home-listings', [
                'listings' => $recentListings,
                'url' => $listingsUrl,
                'createUrl' => $createUrl,
                'editRoute' => 'vendor.property_management.edit',
            ])
            @include('partials.rafa-home-inquiries', ['url' => route('vendor.property_message.index')])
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
