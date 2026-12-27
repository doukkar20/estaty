@php
    $version = $basicInfo->theme_version;
@endphp
@extends("frontend.layouts.layout-v$version")
@section('pageHeading')
    {{ $ticket->subject }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/rafa-account.css') }}?v=20261228">
@endsection

@section('content')
    <div class="rafa-account">
        @include('frontend.user.partials.header', [
            'title' => $ticket->subject,
            'lead' => __('No. :id, :date', ['id' => $ticket->id, 'date' => $ticket->created_at?->translatedFormat('j F Y')]),
        ])
        <div class="container account-body">
            <section class="account-panel ticket-thread" aria-label="{{ __('Messages') }}">
                @if (Session::has('success'))
                    <p class="account-success" role="status">{{ Session::get('success') }}</p>
                @endif
                <div class="ticket-message is-mine">
                    <p class="ticket-author">{{ __('You') }}, <time>{{ $ticket->created_at?->translatedFormat('j F Y, H:i') }}</time></p>
                    <div class="ticket-text">{!! $ticket->description !!}</div>
                    @if ($ticket->attachment)
                        <a class="account-link" href="{{ asset('assets/admin/img/support-ticket/attachment/' . $ticket->attachment) }}" download>{{ __('Download Attachment') }}</a>
                    @endif
                </div>
                @foreach ($ticket->messages as $reply)
                    <div class="ticket-message {{ $reply->type == 2 ? '' : 'is-mine' }}">
                        <p class="ticket-author">{{ $reply->type == 2 ? $websiteInfo->website_title : __('You') }}, <time>{{ $reply->created_at?->translatedFormat('j F Y, H:i') }}</time></p>
                        <div class="ticket-text">{!! $reply->reply !!}</div>
                        @if ($reply->file)
                            <a class="account-link" href="{{ asset('assets/admin/img/support-ticket/' . $reply->file) }}" download>{{ __('Download Attachment') }}</a>
                        @endif
                    </div>
                @endforeach
                @if ($ticket->status == 1)
                    <p class="account-hint">{{ __('Our team has received your question. You can reply here once it has been opened.') }}</p>
                @elseif ($ticket->status != 2)
                    <p class="account-hint">{{ __('This request is closed.') }} <a class="account-link" href="{{ route('user.support_ticket.create') }}">{{ __('Ask a question') }}</a></p>
                @endif
            </section>
            @if ($ticket->status == 2)
                <form class="account-panel account-form is-narrow" action="{{ route('user.support_ticket.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="account-field is-wide">
                        <label for="reply">{{ __('Your message') }}</label>
                        <textarea id="reply" name="reply" rows="6" required>{{ old('reply') }}</textarea>
                        @error('reply')
                            <p class="account-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="account-field is-wide">
                        <label for="file">{{ __('Attachment') }}</label>
                        <input type="file" id="file" name="file" accept=".zip" aria-describedby="file-hint">
                        <p class="account-hint" id="file-hint">{{ __('ZIP file, 20 MB maximum.') }}</p>
                        @error('file')
                            <p class="account-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="rafa-button rafa-button-primary">{{ __('Reply') }}</button>
                </form>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/rafa-account.js') }}?v=20261228"></script>
@endsection
