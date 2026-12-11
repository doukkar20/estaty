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

    <!--====================================================-->
    <!--============== Start Contact Section ===============-->
    <!--====================================================-->
    <div class="contact-area rafa-contact-page">
        <div class="container">
            <div class="row justify-content-center">
                @if (!empty($info->contact_number))
                    <div class="col-lg-4 col-md-6">
                        <div class="card mb-30 color-1" data-aos="fade-up" data-aos-delay="100">
                            <div class="icon">
                                <i class="fal fa-phone-plus"></i>
                            </div>
                            <div class="card-text">

                                <p><a href="tel:{{ $info->contact_number }}">{{ $info->contact_number }}</a></p>

                            </div>
                        </div>
                    </div>
                @endif
                @if (!empty($info->address))
                    <div class="col-lg-4 col-md-6">
                        <div class="card mb-30 color-2" data-aos="fade-up" data-aos-delay="200">
                            <div class="icon">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="card-text">

                                <p>{{ $info->address }}</p>

                            </div>
                        </div>
                    </div>
                @endif
                @if (!empty($info->email_address))
                    <div class="col-lg-4 col-md-6">
                        <div class="card mb-30 color-3" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>
                            <div class="card-text">

                                <p><a href="mailTo:{{ $info->email_address }}">{{ $info->email_address }}</a></p>

                            </div>
                        </div>
                    </div>
                @endif
            </div>



            <div class="row gx-xl-5">
                @php
                    $showOfficeLocation = is_numeric($info->latitude) && is_numeric($info->longitude)
                        && abs((float) $info->latitude) <= 90 && abs((float) $info->longitude) <= 180
                        && ((float) $info->latitude !== 0.0 || (float) $info->longitude !== 0.0);
                @endphp
                @if ($showOfficeLocation)
                    <div class="col-lg-6 mb-30">
                        @include('frontend.partials.location-map', ['location' => $info])
                    </div>
                @endif
                <div class="{{ $showOfficeLocation ? 'col-lg-6' : 'col-lg-8 mx-auto' }} mb-30 order-lg-first">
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
                                    <input type="text" name="name" class="form-control" id="name"
                                        placeholder="{{ __('Enter Your Full Name') }}" />
                                    @error('name')
                                        <div class="help-block with-errors text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-20">
                                    <label for="email">{{ __('Email') }}</label>
                                    <input type="email" name="email" class="form-control" id="email" required
                                        data-error="Enter your email" placeholder="{{ __('Enter Your Email') }}" />
                                    @error('email')
                                        <div class="help-block with-errors text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-20">
                                    <label for="subject">{{ __('Subject') }}</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required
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
                                        placeholder="{{ __('Write Your Message') }}"></textarea>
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
                                <button type="submit" class="btn btn-lg btn-primary"
                                    title="{{ __('Send message') }}">{{ __('Send') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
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
