<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-400 hover:to-red-500 text-white border border-transparent rounded-xl font-black text-xs uppercase tracking-wider shadow-lg shadow-rose-500/20 focus:outline-none focus:ring-2 focus:ring-rose-500 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
