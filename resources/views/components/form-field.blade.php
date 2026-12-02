@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => null,
    'autocomplete' => null,
    'value' => null,
    'required' => false,
])

<div class="sb-form-field">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        autocomplete="{{ $autocomplete }}"
        @if ($required) required @endif
        @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        {{ $attributes->except('aria-describedby')->class(['form-control', $errors->has($name) ? 'is-invalid' : '']) }}
    >
    @error($name)
        <div class="invalid-feedback d-block" id="{{ $name }}-error">{{ $message }}</div>
    @enderror
</div>
