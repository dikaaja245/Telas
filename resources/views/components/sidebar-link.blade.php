@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full px-3 py-2 text-xs font-bold text-[#1E40AF] bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg focus:outline-none transition duration-150 ease-in-out'
            : 'flex items-center w-full px-3 py-2 text-xs font-semibold text-[#0F172A]/60 hover:text-[#0F172A] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] rounded-lg transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>