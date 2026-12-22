<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 border border-transparent rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-amber-500/20 focus:outline-none focus:ring-2 focus:ring-amber-500 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
