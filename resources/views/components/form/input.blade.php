@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'help' => null,
    'id' => null,
])

@php
    $inputId = $id ?? 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
@endphp

<div class="mb-3">
    <label for="{{ $inputId }}" class="form-label fw-medium">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>
    <input
        type="{{ $type }}"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $type === 'password' ? '' : old($errorKey, $value) }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'form-control'.($errors->has($errorKey) ? ' is-invalid' : '')]) }}
    >
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
