<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manhwa Riders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="min-h-screen bg-[#09090b] text-zinc-100 flex flex-col justify-between items-center px-5 pt-8 pb-12 antialiased selection:bg-zinc-700 selection:text-white">

    {{-- Konten Utama (Lebih besar & agak ke atas) --}}
    <main class="w-full max-w-[540px] mt-4 sm:mt-8 flex flex-col items-center text-center">
        {{-- Avatar / Logo Bulat --}}
        <div
            class="w-28 h-28 rounded-full overflow-hidden border border-zinc-800 bg-zinc-900 mb-6 shadow-xl hover:scale-105 hover:border-zinc-500 transition-all duration-300 ease-out">
            <img src="{{ asset('images/anim.jpg') }}" alt="Manhwa Riders Avatar" class="w-full h-full object-cover">
        </div>

        {{-- Judul & Tagline --}}
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">Manhwa Riders</h1>
        <p class="text-base text-zinc-400 mt-2 mb-9">
            Indonesia's Webcomic Reader
        </p>

        {{-- Deretan Tombol Link --}}
        <div class="w-full space-y-4 text-left">
            <a href="{{ route('manhwa.index') }}"
                class="group relative overflow-hidden flex items-center justify-between w-full px-6 py-5 rounded-2xl bg-zinc-900/90 hover:bg-zinc-800/95 border border-zinc-800 hover:border-zinc-400/70 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-black/80 transition-all duration-200 ease-out">
                {{-- Efek kilau lebih jelas menyapu saat hover --}}
                <span
                    class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>

                <span class="relative flex items-center gap-4">
                    <span
                        class="flex items-center justify-center w-10 h-10 rounded-xl bg-zinc-800 group-hover:bg-zinc-700 group-hover:scale-110 group-hover:rotate-3 text-lg text-zinc-200 group-hover:text-white transition-all duration-200">
                        📚
                    </span>
                    <span
                        class="font-semibold text-base sm:text-lg text-zinc-100 group-hover:text-white group-hover:translate-x-0.5 transition-all duration-200">
                        Link Webcomic
                    </span>
                </span>

                <span
                    class="relative text-2xl leading-none text-zinc-500 group-hover:text-white group-hover:translate-x-2 transition-all duration-200">
                    ›
                </span>
            </a>

            <a href=""
                class="group relative overflow-hidden flex items-center justify-between w-full px-6 py-5 rounded-2xl bg-zinc-900/90 hover:bg-zinc-800/95 border border-zinc-800 hover:border-zinc-400/70 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-black/80 transition-all duration-200 ease-out">
                {{-- Efek kilau lebih jelas menyapu saat hover --}}
                <span
                    class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>

                <span class="relative flex items-center gap-4">
                    <span
                        class="flex items-center justify-center w-10 h-10 rounded-xl bg-zinc-800 group-hover:bg-zinc-700 group-hover:scale-110 group-hover:rotate-3 text-lg text-zinc-200 group-hover:text-white transition-all duration-200">
                        🌐
                    </span>
                    <span
                        class="font-semibold text-base sm:text-lg text-zinc-100 group-hover:text-white group-hover:translate-x-0.5 transition-all duration-200">
                        Social Media
                    </span>
                </span>

                <span
                    class="relative text-2xl leading-none text-zinc-500 group-hover:text-white group-hover:translate-x-2 transition-all duration-200">
                    ›
                </span>
            </a>

            <a href=""
                class="group relative overflow-hidden flex items-center justify-between w-full px-6 py-5 rounded-2xl bg-zinc-900/90 hover:bg-zinc-800/95 border border-zinc-800 hover:border-zinc-400/70 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-black/80 transition-all duration-200 ease-out">
                {{-- Efek kilau lebih jelas menyapu saat hover --}}
                <span
                    class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>

                <span class="relative flex items-center gap-4">
                    <span
                        class="flex items-center justify-center w-10 h-10 rounded-xl bg-zinc-800 group-hover:bg-zinc-700 group-hover:scale-110 group-hover:rotate-3 text-lg text-zinc-200 group-hover:text-white transition-all duration-200">
                        🌐
                    </span>
                    <span
                        class="font-semibold text-base sm:text-lg text-zinc-100 group-hover:text-white group-hover:translate-x-0.5 transition-all duration-200">
                        Social Media
                    </span>
                </span>

                <span
                    class="relative text-2xl leading-none text-zinc-500 group-hover:text-white group-hover:translate-x-2 transition-all duration-200">
                    ›
                </span>
            </a>
        </div>
    </main>

    {{-- Footer Bawah --}}
    <footer class="w-full max-w-[540px] pt-10 text-center space-y-1">
        <p class="text-sm italic text-zinc-500">aut vincere aut mori</p>
        <p class="text-xs text-zinc-600">© {{ date('Y') }} Manhwa Riders</p>
    </footer>

</body>

</html>