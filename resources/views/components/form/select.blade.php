@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Pilih --',
    'required' => false,
    'help' => null,
    'id' => null,
])

@php
    $inputId = $id ?? 'field-'.str_replace(['.', '[', ']'], '-', $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $currentVal = old($errorKey, $selected);
    if ($currentVal instanceof \BackedEnum) {
        $currentVal = $currentVal->value;
    }
@endphp

<div class="mb-3">
    <label for="{{ $inputId }}" class="form-label fw-medium">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>
    <select
        id="{{ $inputId }}"
        name="{{ $name }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'form-select'.($errors->has($errorKey) ? ' is-invalid' : '')]) }}
    >
        @if($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected((string) $currentVal === (string) $optValue)>
                {{ $optLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
