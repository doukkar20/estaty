@php
      $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")

@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->contact_page_title : __('Contact') }}
@endsection

@section('metaKeywords')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_keyword_contact }}
    @endif
@endsection

@section('metaDescription')
    @if (!empty($seoInfo))
        {{ $seoInfo->meta_description_contact }}
    @endif
@endsection

@section('content')
    @includeIf('frontend.partials.breadcrumb', [
        'breadcrumb' => $bgImg->breadcrumb,
        'title' => !empty($pageHeading) ? $pageHeading->contact_page_title : __('Contact'),
        'subtitle' => !empty($pageHeading) ? $pageHeading->contact_page_title : __('Contact'),
    ])

    <section class="rafa-contact-page">
        <div class="container rafa-contact-grid">
            <aside class="rafa-contact-sidebar" aria-labelledby="contact-details-title">
                <h2 id="contact-details-title">{{ __('Discuss my project') }}</h2>
                <p>{{ __('Looking to buy, rent or publish a listing? Browse available properties or contact us to discuss your plans.') }}</p>
                <ul class="rafa-contact-details" role="list">
                    @if (filled($info->contact_number))
                        <li>
                            <a class="rafa-contact-method" href="tel:{{ preg_replace('/[^\d+]/', '', $info->contact_number) }}">
                                <i class="fal fa-phone" aria-hidden="true"></i>
                                <span><span>{{ __('Call Now') }}</span><strong><bdi>{{ $info->contact_number }}</bdi></strong></span>
                            </a>
                        </li>
                    @endif
                    @if (filled($info->email_address))
                        <li>
                            <a class="rafa-contact-method" href="mailto:{{ $info->email_address }}">
                                <i class="fal fa-envelope" aria-hidden="true"></i>
                                <span><span>{{ __('Send Email') }}</span><strong><bdi>{{ $info->email_address }}</bdi></strong></span>
                            </a>
                        </li>
                    @endif
                    @if (filled($info->address))
                        <li class="rafa-contact-address"><i class="fal fa-map-marker-alt" aria-hidden="true"></i>{{ $info->address }}</li>
                    @endif
                </ul>
                @include('frontend.partials.location-map', ['location' => $info, 'requireCoordinates' => true])
            </aside>
            <div class="rafa-contact-form-panel">
                <h2>{{ __('Send message') }}</h2>
                @if (Session::has('success'))
                    <div class="alert alert-success">{{ __(Session::get('success')) }}</div>
                @endif
                @if (Session::has('error'))
                    <div class="alert alert-danger" role="alert">{{ __(Session::get('error')) }}</div>
                @endif
                <form id="contactForm" action="{{ route('contact.send_mail') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="name">{{ __('Name') }}</label>
                                <input type="text" name="name" class="form-control" id="name" required autocomplete="name" value="{{ old('name') }}"
                                    placeholder="{{ __('Enter Your Full Name') }}" />
                                @error('name')
                                    <div class="help-block with-errors text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="email">{{ __('Email') }}</label>
                                <input type="email" name="email" class="form-control" id="email" required autocomplete="email" value="{{ old('email') }}"
                                    data-error="Enter your email" placeholder="{{ __('Enter Your Email') }}" />
                                @error('email')
                                    <div class="help-block with-errors text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-20">
                                <label for="subject">{{ __('Subject') }}</label>
                                <input type="text" name="subject" class="form-control" id="subject" required value="{{ old('subject') }}"
                                    placeholder="{{ __('Enter Email Subject') }}" />
                                @error('subject')
                                    <div class="help-block with-errors text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-20">
                                <label for="message">{{ __('Message') }}</label>
                                <textarea name="message" id="message" class="form-control" cols="30" rows="8" required
                                    placeholder="{{ __('Write Your Message') }}">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="help-block with-errors text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @if ($info->google_recaptcha_status == 1)
                            <div class="col-md-12">
                                <div class="form-group mb-20">
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                    @error('g-recaptcha-response')
                                        <div class="help-block with-errors text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-12">
                            <button type="submit" class="rafa-button rafa-button-primary">{{ __('Send message') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if (!empty(showAd(3)))
            <div class="text-center">
                {!! showAd(3) !!}
            </div>
        @endif
    </div>
    <!--============ End Contact Section =============-->
@endsection
