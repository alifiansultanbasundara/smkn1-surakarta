@props([
    'label',
    'value' => 0,
    'icon' => 'bi-bar-chart',
    'subtext' => null,
    'href' => null,
    'counter' => false,
    'accent' => 'primary',
])

<div class="card card-elevated stat-card h-100">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-card-icon flex-shrink-0">
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
        </div>
        <div class="flex-grow-1 min-w-0">
            <div class="text-muted small fw-medium text-truncate">{{ $label }}</div>
            <div class="fs-3 fw-bold text-brand lh-sm" @if($counter) data-counter="{{ (int) $value }}" @endif>
                {{ is_numeric($value) ? number_format((int) $value, 0, ',', '.') : $value }}
            </div>
            @if($subtext)
                <div class="small text-muted text-truncate mt-1">{{ $subtext }}</div>
            @endif
            @if($href)
                <a href="{{ $href }}" class="stretched-link small text-decoration-none fw-medium">Lihat detail &rarr;</a>
            @endif
        </div>
    </div>
</div>
