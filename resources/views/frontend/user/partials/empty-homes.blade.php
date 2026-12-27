<div class="account-empty" data-empty @if ($homes->isNotEmpty()) hidden @endif>
    <p><strong>{{ __('Your next home starts here') }}</strong></p>
    <p>{{ __('Tap the heart on a listing to keep it here, then compare price and area.') }}</p>
    <a class="rafa-button rafa-button-primary" href="{{ route('frontend.properties') }}">{{ __('Explore properties') }}</a>
</div>
<div class="account-undo" role="status" data-undo hidden>
    <span>{{ __('Removed from your saved homes.') }}</span>
    <button type="button">{{ __('Undo') }}</button>
</div>
