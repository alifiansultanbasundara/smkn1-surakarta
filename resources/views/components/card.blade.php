@props(['title' => null, 'subtitle' => null, 'bodyClass' => ''])

<div {{ $attributes->merge(['class' => 'card card-elevated']) }}>
    @if($title || isset($header))
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between gap-2">
            <div>
                @if($title)
                    <h2 class="h6 fw-bold mb-0 text-brand">{{ $title }}</h2>
                @endif
                @if($subtitle)
                    <div class="small text-muted">{{ $subtitle }}</div>
                @endif
            </div>
            @isset($header)
                <div>{{ $header }}</div>
            @endisset
        </div>
    @endif
    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>
</div>
