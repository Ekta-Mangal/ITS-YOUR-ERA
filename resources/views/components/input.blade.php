@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-lg shadow-sm transition-all duration-200 ease-in-out px-4 py-3 text-gray-700 placeholder-gray-400 hover:border-gray-400']) !!} style="border-color: var(--neutral-300);">
