@php
    $brand = $websiteInfo->website_title ?: 'RAFAIMMOBILIER';
    $isHome = request()->routeIs('index');
    $isProperty = request()->routeIs('frontend.property.details') && isset($propertyContent);
    $tags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
    $pageName = $isHome ? __('Real estate in Morocco') : trim(strip_tags($__env->yieldContent('pageHeading')));
    $titleTag = $pageName ? $pageName . ' | ' . $brand : $brand;
    $summary = trim(strip_tags(html_entity_decode($__env->yieldContent('metaDescription'), ENT_QUOTES, 'UTF-8')));
    if ($isProperty && $summary === '') {
        $summary = implode(' Â· ', array_filter([$propertyContent->title, $propertyContent->address]));
    }
    if ($isHome && $summary === '') {
        $summary = __('Buy or rent property in Morocco. Browse RAFAIMMOBILIER listings by city and contact our team.');
    }
    $summary = \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', $summary), 160);
    $canonical = $isProperty ? route('frontend.property.details', $propertyContent->slug) : url()->current();
    $isCatalog = request()->routeIs('frontend.properties', 'frontend.projects', 'blog', 'frontend.vendors');
    $hasFilters = $isCatalog && request()->anyFilled(['title', 'location', 'city', 'category', 'purpose', 'type', 'min', 'max']);
    if ($isCatalog && !$hasFilters && (int) request('page', 1) > 1) {
        $canonical .= '?page=' . (int) request('page');
    }
    $isPrivatePage = request()->is('user/*', 'offline', 'service-unavailable')
        || request()->is('agent/login', 'agent/signup', 'agent/forget-password', 'vendor/login', 'vendor/signup', 'vendor/forget-password');
    $homepage = route('index');
    $agencyId = $homepage . '#agency';
    $agency = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'RealEstateAgent',
        '@id' => $agencyId,
        'name' => $brand,
        'url' => $homepage,
        'logo' => $websiteInfo->logo ? asset('assets/img/' . $websiteInfo->logo) : null,
        'telephone' => $basicInfo->contact_number,
        'email' => $basicInfo->email_address,
        'areaServed' => ['@type' => 'Country', 'name' => 'Morocco'],
    ]);
@endphp
<title>{{ $titleTag }}</title>
@if ($isPrivatePage || $hasFilters)
    <meta name="robots" content="noindex, follow">
@else
    <link rel="canonical" href="{{ $canonical }}">
@endif
@if ($summary !== '')
    <meta name="description" content="{{ $summary }}">
    <meta property="og:description" content="{{ $summary }}">
@endif
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $brand }}">
@hasSection('og:tag')
    @yield('og:tag')
@else
    <meta property="og:title" content="{{ $titleTag }}">
    <meta property="og:url" content="{{ $canonical }}">
@endif
@if ($isHome || request()->routeIs('contact', 'about_us'))
    <script type="application/ld+json">{!! json_encode($agency, $tags) !!}</script>
@endif
@if ($isProperty)
    @php
        $listing = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            '@id' => $canonical . '#listing',
            'name' => $propertyContent->title,
            'description' => $summary,
            'url' => $canonical,
            'image' => $propertyContent->featured_image ? asset('assets/img/property/featureds/' . $propertyContent->featured_image) : null,
            'inLanguage' => $currentLanguageInfo->code,
        ]);
    @endphp
    <script type="application/ld+json">{!! json_encode($listing, $tags) !!}</script>
@endif
