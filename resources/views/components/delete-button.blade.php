@props([
    'action',
    'message' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    'label' => 'Hapus',
    'size' => 'sm',
    'iconOnly' => false,
])

<form method="POST" action="{{ $action }}" class="d-inline" data-confirm="{{ $message }}">
    @csrf
    @method('DELETE')
    <button
        type="submit"
        {{ $attributes->merge(['class' => "btn btn-outline-danger btn-{$size}"]) }}
        @if($iconOnly) aria-label="{{ $label }}" title="{{ $label }}" @endif
    >
        <i class="bi bi-trash" aria-hidden="true"></i>
        @unless($iconOnly)
            <span class="ms-1">{{ $label }}</span>
        @endunless
    </button>
</form>
