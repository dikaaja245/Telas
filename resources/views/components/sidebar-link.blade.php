@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-6 py-3 text-sm font-medium text-indigo-700 bg-indigo-50 border-r-4 border-indigo-600 focus:outline-none transition duration-150 ease-in-out'
            : 'flex items-center w-full px-6 py-3 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
