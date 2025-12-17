@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm mb-2']) }} style="color: var(--text-900);">
    {{ $value ?? $slot }}
</label>
