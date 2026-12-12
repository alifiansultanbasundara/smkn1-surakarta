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
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$resolvedBadge]) }}>
    {{ $resolvedLabel }}
</span>
