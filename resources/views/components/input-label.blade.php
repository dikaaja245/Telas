@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-[11px] uppercase tracking-wider text-slate-400']) }}>
    {{ $value ?? $slot }}
</label>
