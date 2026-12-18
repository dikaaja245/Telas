@props(['active', 'title' => ''])

@php
$classes = ($active ?? false)
            ? 'relative flex items-center w-full px-3.5 py-3 text-xs font-bold text-white bg-slate-800 border border-slate-700 shadow-inner rounded-2xl group transition'
            : 'relative flex items-center w-full px-3.5 py-3 text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800/50 rounded-2xl group transition';

$slotHtml = (string) $slot;
preg_match('/<svg.*?<\/svg>/s', $slotHtml, $matches);
$icon = $matches[0] ?? '';
$label = trim(strip_tags(str_replace($icon, '', $slotHtml)));
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} x-data="{ tip: false }"
    @click="if (window.innerWidth < 768) { sidebarOpen = false; } else if (!sidebarOpen) { sidebarOpen = true; }"
    @mouseenter="tip = true" @mouseleave="tip = false" @focus="tip = true" @blur="tip = false">
    <span class="flex-shrink-0 flex items-center justify-center">{!! $icon !!}</span>

    <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="ml-3 truncate">{{ $label }}</span>

    <span x-show="!sidebarOpen && tip" x-cloak x-transition.opacity.duration.150ms
        class="absolute left-full top-1/2 -translate-y-1/2 ml-3 z-[70] whitespace-nowrap rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-[11px] font-bold text-white shadow-xl pointer-events-none">
        {{ $label }}
    </span>
</a>