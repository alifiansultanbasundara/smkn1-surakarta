@props([
    'name',
    'label',
    'required' => false,
    'help' => null,
    'preview' => false,
    'currentImage' => null,
    'id' => null,
])

@php
    $inputId = $id ?? 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $previewId = $inputId.'-preview';
@endphp

<div class="mb-3">
    <label for="{{ $inputId }}" class="form-label fw-medium">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>
    <input
        type="file"
        id="{{ $inputId }}"
        name="{{ $name }}"
        @if($required) required @endif
        @if($preview) data-preview-target="#{{ $previewId }}" @endif
        {{ $attributes->merge(['class' => 'form-control'.($errors->has($errorKey) ? ' is-invalid' : '')]) }}
    >
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if($preview)
        <div class="mt-2">
            <img
                id="{{ $previewId }}"
                src="{{ $currentImage ?: '' }}"
                alt="Pratinjau gambar"
                class="img-thumbnail {{ $currentImage ? '' : 'd-none' }}"
                style="max-height: 150px;"
            >
        </div>
    @endif
</div>
