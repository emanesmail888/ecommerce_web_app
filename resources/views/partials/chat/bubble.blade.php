{{-- One chat bubble. $mine = sent by the person viewing; $meta = small caption. --}}
<div class="bubble {{ $mine ? 'me' : 'them' }} {{ $message->image ? 'has-image' : '' }}" data-id="{{ $message->id }}">
    @if ($message->image)
        <a href="{{ $message->imageUrl() }}" class="chat-image" data-lightbox>
            <img src="{{ $message->imageUrl('thumb') }}" alt="{{ __('Photo') }}" loading="lazy">
        </a>
    @endif
    @if ($message->body)<span>{{ $message->body }}</span>@endif
    <small>{{ $meta }}</small>
</div>
