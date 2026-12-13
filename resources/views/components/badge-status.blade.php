@props(['status', 'label' => null, 'badge' => null])

@php
    $resolvedLabel = $label;
    $resolvedBadge = $badge;

    if (is_object($status) && method_exists($status, 'label') && method_exists($status, 'badge')) {
        $resolvedLabel ??= $status->label();
        $resolvedBadge ??= $status->badge();
    } elseif (is_bool($status)) {
        $resolvedLabel ??= $status ? 'Aktif' : 'Nonaktif';
        $resolvedBadge ??= $status ? 'bg-success' : 'bg-secondary';
    } else {
        $resolvedLabel ??= (string) $status;
        $resolvedBadge ??= 'bg-secondary';
    }
    $softMap = [
        'bg-success' => 'badge-soft-success',
        'bg-warning text-dark' => 'badge-soft-warning',
        'bg-warning' => 'badge-soft-warning',
        'bg-danger' => 'badge-soft-danger',
        'bg-secondary' => 'badge-soft-secondary',
        'bg-primary' => 'badge-soft-primary',
        'bg-info text-dark' => 'badge-soft-info',
        'bg-info' => 'badge-soft-info',
    ];

    $finalBadge = $softMap[$resolvedBadge] ?? $resolvedBadge;
@endphp

<span {{ $attributes->merge(['class' => 'badge rounded-pill px-2 py-1 '.$finalBadge]) }}>
    {{ $resolvedLabel }}
</span>
