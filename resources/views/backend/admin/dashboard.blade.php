@extends('backend.layout')

@section('content')
    @php
        $isOwner = is_null($roleInfo);
        $permissions = (array) json_decode($roleInfo?->permissions ?? '[]', true);
        $canViewPayments = $isOwner || in_array('Total Earning', $permissions, true);
        $canViewUsers = $isOwner || in_array('User Management', $permissions, true);
        $metrics = [
            [$canViewUsers, __('Users'), $totalUser, 'fas fa-user', 'admin.user_management.registered_users', []],
            [$isOwner || in_array('Vendors Management', $permissions, true), __('Vendors'), $vendors, 'fas fa-building', 'admin.vendor_management.registered_vendor', []],
            [$canViewPayments, __('Payment Logs'), $payment_log, 'fas fa-money-check-alt', 'admin.payment-log.index', []],
            [$isOwner || in_array('Blog Management', $permissions, true), __('Blog'), $totalBlog, 'fas fa-file-alt', 'admin.blog_management.blogs', ['language' => $defaultLang->code]],
            [$canViewUsers, __('Subscribers'), $totalSubscriber, 'fas fa-bell', 'admin.user_management.subscribers', []],
        ];
    @endphp
    <div class="rafa-admin-home">
        <section class="rafa-admin-hero" aria-labelledby="admin-home-title">
            <div>
                <h1 id="admin-home-title">{{ __('Dashboard') }}</h1>
                <p>{{ $authAdmin->first_name ?: $authAdmin->username }}</p>
            </div>
            <a class="rafa-admin-primary" href="{{ $isOwner ? route('admin.property_management.type') : route('admin.edit_profile') }}">
                <i class="{{ $isOwner ? 'fas fa-plus' : 'fas fa-user' }}" aria-hidden="true"></i>
                {{ $isOwner ? __('Publish a property') : __('Edit profile') }}
            </a>
        </section>

        @if ($isOwner)
            <section aria-labelledby="admin-listings-title">
                <h2 id="admin-listings-title">{{ __('Properties') }}</h2>
                <div class="rafa-admin-listing-grid">
                    <a class="rafa-admin-panel rafa-admin-panel-link" href="{{ route('admin.property_management.properties', ['language' => $defaultLang->code]) }}">
                        <i class="fas fa-home" aria-hidden="true"></i>
                        <strong>{{ $activeListings }}</strong>
                        <span>{{ __('Active listings') }}</span>
                    </a>
                    <div class="rafa-admin-panel">
                        <i class="fas fa-clock" aria-hidden="true"></i>
                        <strong>{{ $pendingListings }}</strong>
                        <span>{{ __('Pending approval') }}</span>
                    </div>
                    <a class="rafa-admin-panel rafa-admin-panel-link" href="{{ route('admin.property_message.index') }}">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <span>{{ __('Read inquiries') }}</span>
                    </a>
                </div>
            </section>
        @endif

        @if (collect($metrics)->contains(fn ($metric) => $metric[0]))
            <section aria-labelledby="admin-overview-title">
                <h2 id="admin-overview-title">{{ __('Overview') }}</h2>
                <div class="rafa-admin-stat-grid">
                    @foreach ($metrics as [$allowed, $label, $value, $icon, $route, $parameters])
                        @if ($allowed)
                            <a class="rafa-admin-panel rafa-admin-panel-link" href="{{ route($route, $parameters) }}">
                                <i class="{{ $icon }}" aria-hidden="true"></i>
                                <strong>{{ $value }}</strong>
                                <span>{{ $label }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        @if ($canViewPayments || $canViewUsers)
            <section class="rafa-admin-activity" aria-labelledby="admin-activity-title">
                <h2 id="admin-activity-title">{{ __('Activity') }} ({{ date('Y') }})</h2>
                <div class="rafa-admin-chart-grid">
                    @foreach ([
                        [$canViewPayments, 'packagePurchaseChart', __('Monthly Package Purchase')],
                        [$canViewUsers, 'userChart', __('Month wise registered users')],
                    ] as [$allowed, $chart, $label])
                        @if ($allowed)
                            <div class="rafa-admin-panel rafa-admin-chart">
                                <h3>{{ $label }}</h3>
                                <div class="chart-container">
                                    <canvas id="{{ $chart }}" role="img" aria-label="{{ $label }}"></canvas>
                                </div>
                                <p class="rafa-chart-empty" hidden>{{ __('No activity yet this year. New activity will appear here.') }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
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
        <script src="{{ asset('assets/js/chart-init.js') }}"></script>
    @endif
@endsection
