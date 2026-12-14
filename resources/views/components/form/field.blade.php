@props(['label' => false, 'name', 'type' => 'text', 'value' => null])

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="label">{{ $label }}</label> 
    @endif

    @if ($type === "textarea")
        <textarea
            name="{{ $name }}"
            id="{{ $name }}"
            type="textarea"
            class='textarea'
            {{ $attributes }}
        >{{ old($name, $value) }}</textarea>
    @else 
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            class="input"
            {{ $attributes }}
            value="{{ old($name, $value) }}"
        />
    @endif

    <x-form.error name="{{ $name }}"/>
</div>
