@props([
    'name' => 'A',
    'size' => 'lg',
    'showRing' => true,
])

@php
    // Avatar menggunakan warna palet utama aplikasi (Navy) tanpa gradasi
    $char = strtoupper(substr(trim($name), 0, 1));

    $sizeClasses = match ($size) {
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-11 h-11 text-base',
        default => 'w-11 h-11 text-base',
    };
@endphp

<div
    {{ $attributes->merge(['class' => 'rounded-xl flex items-center justify-center font-black text-white flex-shrink-0 transition-transform duration-200 hover:scale-105 shadow-lg ' . $sizeClasses . ($showRing ? ' ring-2 ring-white/10' : '')]) }}
    style="background-color: #2F4156;"
    title="{{ $name }}"
>{{ $char }}</div>
