{{-- One line of the house is drawn for each completed profile detail. --}}
@php
    $fields = ['name' => __('Name'), 'email' => __('Email'), 'phone' => __('Phone'), 'city' => __('City'), 'country' => __('Country'), 'address' => __('Address')];
    $missing = array_filter($fields, fn ($label, $field) => blank($authUser->{$field}), ARRAY_FILTER_USE_BOTH);
    $done = count($fields) - count($missing);
    $lines = ['M14 100H106', 'M26 100V52', 'M94 100V52', 'M12 61L60 20', 'M60 20L108 61', 'M50 100V78a10 10 0 0 1 20 0V100'];
@endphp
<section class="account-panel account-profile" aria-labelledby="profile-title">
    <svg class="profile-house {{ $missing ? '' : 'is-complete' }}" viewBox="0 0 120 112" data-house="{{ $done }}" role="img"
        aria-label="{{ __(':done of :total details added', ['done' => $done, 'total' => count($fields)]) }}">
        @foreach ($lines as $index => $line)
            <path class="house-plan" d="{{ $line }}" />
        @endforeach
        @foreach (array_slice($lines, 0, $done) as $line)
            <path class="house-line" d="{{ $line }}" pathLength="1" />
        @endforeach
    </svg>
    <div>
        <h2 id="profile-title">{{ $missing ? __('Complete your profile') : __('Your profile is complete') }}</h2>
        <p>{{ $missing ? __(':done of :total details added', ['done' => $done, 'total' => count($fields)]) . '.' : $authUser->email }}</p>
        @if ($missing)
            <ul class="profile-missing">
                @foreach ($missing as $field => $label)
                    <li><a href="{{ route('user.edit_profile') }}#{{ $field }}"><i class="fas fa-plus" aria-hidden="true"></i> {{ $label }}</a></li>
                @endforeach
            </ul>
        @else
            <a class="account-link" href="{{ route('user.edit_profile') }}">{{ __('Edit Profile') }}</a>
        @endif
    </div>
</section>
