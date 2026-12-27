@php
    [$state, $stateClass] = match ((int) $ticket->status) {
        1 => [__('Pending'), 'is-pending'],
        2 => [__('Open'), 'is-open'],
        default => [__('Closed'), 'is-closed'],
    };
@endphp
<a class="ticket-row" href="{{ route('user.support_ticket.message', $ticket->id) }}">
    <span class="ticket-subject">{{ $ticket->subject }}</span>
    <span class="ticket-date">{{ __('No. :id, :date', ['id' => $ticket->id, 'date' => $ticket->created_at?->translatedFormat('j F Y')]) }}</span>
    <span class="ticket-state {{ $stateClass }}">{{ $state }}</span>
</a>
