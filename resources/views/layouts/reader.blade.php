<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manhwa Riders - Baca Komik Sub Indo')</title>
    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkbg: '#060913',
                        cardbg: '#0D1323',
                        cardhover: '#131C33',
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #060913;
        }

        ::-webkit-scrollbar-thumb {
            background: #1E293B;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0EA5E9;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-darkbg text-slate-100 min-h-screen flex flex-col antialiased selection:bg-sky-500 selection:text-white">

    <!-- NAVBAR UTAMA (Futuristic Blue Theme) -->
    <header x-data="{ searchOpen: {{ request('q') ? 'true' : 'false' }}, mobileMenu: false }"
        class="sticky top-0 z-50 bg-[#060913]/90 backdrop-blur-md border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-[auto_1fr_auto] items-center gap-4 h-16">

                <!-- Kiri: Brand Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('manhwa.index') }}" class="flex items-center gap-2.5 group">
                        <div
                            class="w-9 h-9 rounded-lg bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white font-black text-lg shadow-lg shadow-sky-500/30 group-hover:scale-105 transition">
                            MR
                        </div>
                        <span class="font-extrabold text-lg tracking-wider text-white">MANHWA<span
                                class="text-sky-400">RIDERS</span></span>
                    </a>
                </div>

                <!-- Tengah: Menu Utama Desktop -->
                <nav class="hidden md:flex items-center justify-center gap-7 text-sm font-medium">
                    <a href="{{ route('manhwa.index') }}"
                        class="{{ request()->routeIs('manhwa.index') ? 'text-sky-400 border-b-2 border-sky-400 py-5' : 'text-slate-300 hover:text-sky-400 transition' }}">Home</a>
                    <a href="{{ route('komik.index') }}" class="text-slate-300 hover:text-sky-400 transition">Komik</a>
                    <a href="{{ route('library') }}"
                        class="{{ request()->routeIs('library') ? 'text-sky-400 border-b-2 border-sky-400 py-5' : 'text-slate-300 hover:text-sky-400 transition' }}">Pustaka</a>
                    <a href="{{ Route::has('welcome') ? route('welcome') : url('/welcome') }}"
                        class="text-slate-300 hover:text-sky-400 transition">Portal</a>
                </nav>

                <!-- Kanan: Search & Profile -->
                <div class="flex items-center justify-end gap-3 shrink-0">
                    <!-- Tombol Search Cepat -->
                    <button @click="searchOpen = !searchOpen"
                        class="p-2 text-slate-400 hover:text-sky-400 hover:bg-slate-800/70 rounded-full transition"
                        title="Cari Komik">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <!-- Menu Akun -->
                    @auth
                        @php
                            $currentUser = auth()->user();
                            $isAdminUser = strtolower((string) $currentUser->email) === 'admin@manhwariders.admin';
                        @endphp
                        <div class="relative" x-data="{ profileOpen: false }" @click.outside="profileOpen = false" @keydown.escape.window="profileOpen = false">
                            <button type="button"
                                @click="profileOpen = !profileOpen"
                                :aria-expanded="profileOpen"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-900 border border-slate-800 hover:border-sky-500/50 text-xs font-medium transition cursor-pointer">
                                <span
                                    class="w-6 h-6 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center font-bold uppercase">
                                    {{ substr($currentUser->name, 0, 1) }}
                                </span>
                                <span class="hidden sm:inline max-w-[140px] truncate">{{ $currentUser->name }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="{ 'rotate-180': profileOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="profileOpen"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-60 rounded-2xl bg-[#0D1323] border border-slate-800 shadow-2xl shadow-black/60 py-2 z-50">
                                <div class="px-4 py-2.5 border-b border-slate-800/80">
                                    <p class="text-sm font-semibold text-white truncate">{{ $currentUser->name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ $currentUser->email }}</p>
                                </div>

                                @if ($isAdminUser)
                                    <div class="py-1">
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800/70 hover:text-sky-400 transition">
                                            <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                                            </svg>
                                            <span>Dashboard Admin</span>
                                        </a>
                                    </div>
                                @endif

                                <div class="border-t border-slate-800/80 pt-1">
                                    <form method="POST" action="{{ route('admin.logout') }}">
                                        @csrf
                                        <input type="hidden" name="redirect_to" value="reader">
                                        <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-400 hover:bg-red-950/40 hover:text-red-300 transition text-left cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ Route::has('login') ? route('login') : route('admin.login') }}"
                            class="px-4 py-1.5 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-semibold text-xs transition shadow-md shadow-sky-500/25">
                            Masuk
                        </a>
                    @endauth

                    <!-- Tombol Menu Mobile -->
                    <button @click="mobileMenu = !mobileMenu"
                        class="md:hidden p-2 text-slate-400 hover:text-white rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Bar Pencarian Cepat -->
        <div x-show="searchOpen" x-cloak x-transition class="border-t border-slate-800/80 bg-[#080C1A] px-4 py-3">
            <form action="{{ route('manhwa.index') }}" method="GET" class="max-w-3xl mx-auto flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul manhwa..."
                    class="w-full bg-slate-900/90 border border-slate-700 focus:border-sky-400 rounded-lg px-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-sky-400">
                @if (request('q'))
                    <a href="{{ route('manhwa.index') }}"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium text-sm rounded-lg transition flex items-center">
                        Reset
                    </a>
                @endif
                <button type="submit"
                    class="px-5 py-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-semibold text-sm rounded-lg transition shadow-sm shadow-sky-500/20">
                    Cari
                </button>
            </form>
        </div>

        <!-- Menu Dropdown Mobile -->
        <div x-show="mobileMenu" x-cloak
            class="md:hidden border-t border-slate-800 bg-[#080C1A] px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('manhwa.index') }}" class="block py-1.5 text-sky-400 font-semibold">Home</a>
            <a href="{{ route('komik.index') }}" @click="mobileMenu = false"
                class="block py-1.5 text-slate-300 hover:text-sky-400">Komik</a>
            <a href="{{ route('library') }}"
                class="block py-1.5 {{ request()->routeIs('library') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-sky-400' }}">Pustaka</a>
            <a href="{{ Route::has('welcome') ? route('welcome') : url('/welcome') }}"
                class="block py-1.5 text-slate-300 hover:text-sky-400">Portal</a>
        </div>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-900 bg-[#04060E] py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
            <p class="font-bold text-sm tracking-wider text-slate-200">MANHWA<span class="text-sky-400">RIDERS</span>
            </p>
            <p class="text-xs text-slate-500">Baca Manga, Manhwa, dan Manhua Bahasa Indonesia secara gratis & nyaman.
            </p>
            <p class="text-[11px] text-slate-600 pt-2">© {{ date('Y') }} Manhwa Riders. All rights reserved.</p>
        </div>
    </footer>

    @include('partials.login-required-modal')

</body>

</html>