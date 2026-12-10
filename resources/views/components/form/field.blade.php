@props(['label', 'name', 'type' => 'text'])
<div class="space-y-4">
    <label for="{{ $name }}" class="{{ $name }}">{{ $label }}</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        class="input"
        {{ $attributes }}
        value="{{ old($name, '') }}"
    />

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
