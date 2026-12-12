@props(['paginator'])

@if($paginator->total() > 0)
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
        <div class="small text-muted">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>
        <div>
            {{ $paginator->withQueryString()->links() }}
        </div>
    </div>
@endif
