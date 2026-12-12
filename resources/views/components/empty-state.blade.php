@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="text-center py-5 px-3">
    <div class="fs-1 text-muted mb-2">
        <i class="bi {{ $icon }}" aria-hidden="true"></i>
    </div>
    <h3 class="h6 fw-semibold text-dark mb-1">{{ $title }}</h3>
    <p class="text-muted small mb-3">{{ $description }}</p>
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm">
            {{ $actionLabel }}
        </a>
    @endif
    {{ $slot }}
</div>
