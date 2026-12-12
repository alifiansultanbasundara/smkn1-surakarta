@props([
    'name',
    'label',
    'checked' => false,
    'value' => 1,
    'help' => null,
    'id' => null,
])

@php
    $inputId = $id ?? 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $isChecked = old() ? (bool) old($errorKey) : (bool) $checked;
@endphp

<div class="mb-3 form-check">
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        type="checkbox"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($isChecked)
        {{ $attributes->merge(['class' => 'form-check-input'.($errors->has($errorKey) ? ' is-invalid' : '')]) }}
    >
    <label for="{{ $inputId }}" class="form-check-label fw-medium">{{ $label }}</label>
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
