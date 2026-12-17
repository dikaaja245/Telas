@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-4 py-3 text-xs font-bold text-white bg-slate-800 border border-slate-700 shadow-inner rounded-2xl group transition'
            : 'flex items-center w-full px-4 py-3 text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800/50 rounded-2xl group transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>