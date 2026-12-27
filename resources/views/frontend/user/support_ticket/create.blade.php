@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ !empty($pageHeading) ? $pageHeading->support_ticket_create_page_title : __('Create a Support Ticket') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', ['title' => __('Ask a question')])
        <div class="container account-body">
            <form class="account-panel account-form is-narrow" action="{{ route('user.support_ticket.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if (Session::has('success'))
                    <p class="account-success" role="status">{{ Session::get('success') }}</p>
                @endif
                    <div class="account-field">
                        <label for="subject">{{ __('Subject') }}</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                        @error('subject')
                            <p class="account-error" id="subject-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field">
                        <label for="email">{{ __('Reply to') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email', Auth::guard('web')->user()->email) }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p class="account-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field is-wide">
                        <label for="description">{{ __('Your message') }}</label>
                        <textarea id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="account-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field is-wide">
                        <label for="attachment">{{ __('Attachment') }}</label>
                        <input type="file" id="attachment" name="attachment" accept=".zip" aria-describedby="attachment-hint">
                        <p class="account-hint" id="attachment-hint">{{ __('ZIP file, 20 MB maximum.') }}</p>
                        @error('attachment')
                            <p class="account-error">{{ $message }}</p>
                        @enderror
                    </div>
                <button type="submit" class="rafa-button rafa-button-primary">{{ __('Send my question') }}</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
