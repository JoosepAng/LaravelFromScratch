@props(['label', 'name', 'type' => 'text'])

<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        class="input"
        value="{{ old($name) }}"
        autocomplete="{{ $name }}"
        {{ $attributes }}
    >

    @error($name)
    <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>
