@if ($footerSectionStatus == 1)
    @php
        $footerSocialLinks = collect($socialMediaInfos)->filter(function ($link) {
            $host = strtolower((string) parse_url($link->url ?? '', PHP_URL_HOST));
            return $host !== '' && !in_array($host, ['example.com', 'www.example.com', 'example.coms', 'www.example.coms'], true);
        });
    @endphp
    <footer class="rafa-public-footer">
        <div class="container">
            <div class="rafa-footer-main">
                <div class="rafa-footer-identity">
                    <a class="rafa-footer-logo" href="{{ route('index') }}">
                        @if (!empty($basicInfo->footer_logo))
                            <img src="{{ asset('assets/img/' . $basicInfo->footer_logo) }}"
                                alt="RAFAIMMOBILIER" loading="lazy" decoding="async">
                        @else
                            RAFAIMMOBILIER
                        @endif
                    </a>
                    @if (filled($footerInfo?->about_company))
                        <p>{{ $footerInfo->about_company }}</p>
                    @endif
                    @if ($footerSocialLinks->isNotEmpty())
                        <ul class="rafa-footer-social" role="list">
                            @foreach ($footerSocialLinks as $socialMediaInfo)
                                <li>
                                    <a href="{{ $socialMediaInfo->url }}" target="_blank" rel="noopener"
                                        aria-label="{{ \Illuminate\Support\Str::headline(\Illuminate\Support\Str::afterLast($socialMediaInfo->icon, 'fa-')) }}">
                                        <i class="{{ $socialMediaInfo->icon }}" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <nav aria-labelledby="rafa-footer-links-title">
                    <h2 id="rafa-footer-links-title">{{ __('Useful Links') }}</h2>
                    <ul class="rafa-footer-directory" role="list">
                        <li><a href="{{ route('frontend.properties', ['purpose' => 'sale']) }}">{{ __('Buy') }}</a></li>
                        <li><a href="{{ route('frontend.properties', ['purpose' => 'rent']) }}">{{ __('Rent') }}</a></li>
                        @foreach ($quickLinkInfos as $quickLinkInfo)
                            <li><a href="{{ $quickLinkInfo->url }}">{{ $quickLinkInfo->title }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div>
                    <h2>{{ __('Contact Us') }}</h2>
                    <ul class="rafa-footer-directory rafa-footer-contact" role="list">
                        @if (filled($basicInfo->contact_number))
                            <li><i class="fal fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^\d+]/', '', $basicInfo->contact_number) }}"><bdi>{{ $basicInfo->contact_number }}</bdi></a></li>
                        @endif
                        @if (filled($basicInfo->email_address))
                            <li><i class="fal fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $basicInfo->email_address }}"><bdi>{{ $basicInfo->email_address }}</bdi></a></li>
                        @endif
                        @if (filled($basicInfo->address))
                            <li><i class="fal fa-map-marker-alt" aria-hidden="true"></i><span>{{ $basicInfo->address }}</span></li>
                        @endif
                    </ul>
                    <a class="rafa-footer-contact-button" href="{{ route('contact') }}">{{ __('Discuss my project') }}</a>
                </div>
            </div>

            <div class="rafa-footer-bottom">
                @if (filled($footerInfo?->copyright_text))
                    <div>{!! $footerInfo->copyright_text !!}</div>
                @endif
            </div>
        </div>
    </footer>
@endif
