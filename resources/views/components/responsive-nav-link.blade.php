@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-cute-pink-500 text-start text-base font-medium text-cute-pink-700 bg-cute-pink-50 focus:outline-none focus:text-cute-pink-800 focus:bg-cute-pink-100 focus:border-cute-pink-700 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-cute-pink-600 hover:bg-cute-pink-50 hover:border-cute-pink-300 focus:outline-none focus:text-cute-pink-600 focus:bg-cute-pink-50 focus:border-cute-pink-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
