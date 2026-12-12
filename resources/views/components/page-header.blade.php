@props(['title', 'subtitle' => null])

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4 pb-2 border-bottom">
    <div>
        <h1 class="h3 fw-bold mb-1 text-brand">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-muted mb-0 small">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions) || $slot->isNotEmpty())
        <div class="d-flex flex-wrap gap-2">
            {{ $actions ?? $slot }}
        </div>
    @endif
</div>
