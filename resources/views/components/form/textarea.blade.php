@props([
    'name',
    'label',
    'value' => null,
    'rows' => 4,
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
    <textarea
        id="{{ $inputId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'form-control'.($errors->has($errorKey) ? ' is-invalid' : '')]) }}
    >{{ old($errorKey, $value) }}</textarea>
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
