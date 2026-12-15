@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-6 py-3 text-sm font-semibold text-blue-900 bg-white/90 rounded-2xl shadow-sm focus:outline-none transition duration-150 ease-in-out mx-4 w-[calc(100%-2rem)]'
            : 'flex items-center w-full px-6 py-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/10 rounded-2xl transition duration-150 ease-in-out mx-4 w-[calc(100%-2rem)]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
