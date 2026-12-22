<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl font-bold text-xs text-slate-300 uppercase tracking-wider hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500 transition ease-in-out duration-150 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
