@props([
    'action',
    'placeholder' => 'Cari data...',
    'queryName' => 'q',
    'resetUrl' => null,
])

<form method="GET" action="{{ $action }}" class="search-toolbar">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4 col-lg">
            <label for="search-{{ $queryName }}" class="form-label small text-muted fw-medium mb-1">Pencarian</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                <input
                    type="search"
                    id="search-{{ $queryName }}"
                    name="{{ $queryName }}"
                    value="{{ request($queryName) }}"
                    class="form-control"
                    placeholder="{{ $placeholder }}"
                >
            </div>
        </div>

        {{ $slot }}

        <div class="col-12 col-sm-auto d-flex gap-2 ms-lg-auto">
            <button type="submit" class="btn btn-primary flex-fill flex-sm-grow-0 text-nowrap">
                <i class="bi bi-funnel me-1" aria-hidden="true"></i> Terapkan
            </button>
            @if($resetUrl)
                <a href="{{ $resetUrl }}" class="btn btn-outline-secondary flex-fill flex-sm-grow-0 text-nowrap">Reset</a>
            @endif
        </div>
    </div>
</form>
