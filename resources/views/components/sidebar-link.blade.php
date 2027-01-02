@props(['active', 'title' => ''])

@php
$classes = ($active ?? false)
            ? 'sidebar-link is-active relative flex items-center w-full px-3.5 py-3 text-xs font-bold text-white bg-slate-800 border border-slate-700 shadow-inner rounded-2xl group transition'
            : 'sidebar-link relative flex items-center w-full px-3.5 py-3 text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800/50 rounded-2xl group transition';

$slotHtml = (string) $slot;
preg_match('/<svg.*?<\/svg>/s', $slotHtml, $matches);
$icon = $matches[0] ?? '';
$label = trim(strip_tags(str_replace($icon, '', $slotHtml)));
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}
    @click="if (window.innerWidth < 768) { sidebarOpen = false; }">
    <span class="flex-shrink-0 flex items-center justify-center">{!! $icon !!}</span>

    <span x-show="sidebarOpen" x-cloak x-transition.opacity.duration.200ms class="ml-3 truncate">{{ $label }}</span>
</a>