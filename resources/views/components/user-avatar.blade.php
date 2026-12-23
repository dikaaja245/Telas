@props([
    'name' => 'A',
    'size' => 'lg',
    'showRing' => true,
])

@php
    // Gradien dinamis: hasilkan warna unik dari huruf pertama nama
    $char = strtoupper(substr(trim($name), 0, 1));
    $charCode = ord($char);
    $h1 = ($charCode * 47) % 360;
    $h2 = ($h1 + 40) % 360;
    $gradient = "linear-gradient(135deg, hsl({$h1}, 85%, 60%), hsl({$h2}, 85%, 45%))";

    $sizeClasses = match ($size) {
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-11 h-11 text-base',
        default => 'w-11 h-11 text-base',
    };
@endphp

<div
    {{ $attributes->merge(['class' => 'rounded-xl flex items-center justify-center font-black text-white flex-shrink-0 transition-transform duration-200 hover:scale-105 shadow-lg ' . $sizeClasses . ($showRing ? ' ring-2 ring-white/10' : '')]) }}
    style="background-image: {{ $gradient }}, linear-gradient(135deg, #3b82f6, #8b5cf6); background-blend-mode: overlay;"
    title="{{ $name }}"
>{{ $char }}</div>
