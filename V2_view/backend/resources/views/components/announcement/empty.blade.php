<div class="qa-card qa-empty">
    <img src="{{ asset('img/placeholder.svg') }}" alt="">
    <h2 class="h5 mb-1">{{ $title ?? 'Aucune annonce' }}</h2>
    @isset($text)<p class="mb-0">{{ $text }}</p>@endisset
</div>
