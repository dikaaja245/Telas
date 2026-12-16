<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TELAS - Telkom Equipment & Asset System</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen relative overflow-hidden bg-no-repeat bg-cover bg-center" style="background-image: url('{{ asset('images/bg-telas.jpg') }}');">

        <!-- Top Right Auth Links / Catalog -->
        <div class="absolute top-6 right-8 z-10 flex items-center gap-3">
            <a href="{{ route('borrowings.catalog') }}" class="flex items-center gap-2 bg-white/25 hover:bg-white/35 backdrop-blur-md px-5 py-2.5 rounded-2xl shadow-lg border border-white/40 text-white font-bold text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <span>Cek Katalog Aset</span>
            </a>
            <a href="{{ route('login') }}" class="bg-[#0047BB] hover:bg-blue-800 text-white px-6 py-2.5 rounded-2xl shadow-lg border border-blue-400/50 font-bold text-sm transition">
                Log in
            </a>
        </div>

    </body>
</html>
