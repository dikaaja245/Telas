@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-3 py-2 text-xs font-bold text-white bg-blue-600 rounded-xl shadow-md focus:outline-none transition duration-150 ease-in-out'
            : 'flex items-center w-full px-3 py-2 text-xs font-medium text-white/70 hover:text-white hover:bg-white/5 rounded-xl transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>