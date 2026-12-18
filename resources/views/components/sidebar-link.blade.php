@props(['active', 'title' => ''])

@php
$isActive = $active ?? false;
$classes = $isActive
            ? 'flex items-center w-full px-3.5 py-3 text-xs font-extrabold text-amber-400 bg-amber-400/10 border border-amber-400/30 shadow-md shadow-amber-500/5 rounded-2xl group transition relative'
            : 'flex items-center w-full px-3.5 py-3 text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800/50 rounded-2xl group transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} title="{{ $title }}">
    {{ $slot }}
</a>