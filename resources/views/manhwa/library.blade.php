@extends('layouts.reader')

@section('title', 'Pustaka Saya - Manhwa Riders')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-800/80">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-400">Manhwa Riders</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-white mt-1">Pustaka Saya</h1>
                <p class="text-sm text-slate-400 mt-1">
                    Daftar manhwa yang sudah kamu simpan ke bookmark.
                </p>
            </div>

            @auth
                <span class="self-start sm:self-auto bg-slate-900 border border-sky-500/25 text-sky-400 px-4 py-2 rounded-xl text-sm font-semibold">
                    {{ $bookmarks->total() }} Tersimpan
                </span>
            @endauth
        </div>

        {{-- Notifikasi Status --}}
        @if (session('status'))
            <div class="rounded-xl bg-emerald-950/60 border border-emerald-800/70 px-4 py-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @guest
            <div class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-10 sm:p-12 text-center space-y-5 max-w-xl mx-auto">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-sky-500/10 border border-sky-500/25 flex items-center justify-center text-sky-400">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div class="space-y-1.5">
                    <h2 class="text-xl font-bold text-white">Login Diperlukan</h2>
                    <p class="text-sm text-slate-400">
                        Untuk mengakses fitur ini, kamu diharuskan login terlebih dahulu.
                    </p>
                </div>
                <div>
                    <a href="{{ Route::has('login') ? route('login') : route('admin.login') }}"
                       class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-sm font-semibold transition shadow-md shadow-sky-500/25">
                        Login
                    </a>
                </div>
            </div>
        @else
            {{-- Daftar Manhwa yang Di-bookmark --}}
            @if ($bookmarks->isEmpty())
            <div class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-10 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h2 class="text-lg font-semibold text-white">Pustaka masih kosong</h2>
                    <p class="text-sm text-slate-400 max-w-md mx-auto">
                        Kamu belum mem-bookmark manhwa apa pun. Jelajahi katalog dan tekan tombol Bookmark untuk menyimpannya di sini.
                    </p>
                </div>
                <a href="{{ route('manhwa.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-sm font-semibold transition shadow-md shadow-sky-500/20">
                    Jelajahi Manhwa
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($bookmarks as $bookmark)
                    @php
                        $manhwa = $bookmark->manhwa;
                        if (! $manhwa) {
                            continue;
                        }
                        $rawCover = trim((string) ($manhwa->cover_image ?? ''));
                        $coverUrl = $rawCover === ''
                            ? null
                            : (preg_match('#^https?://#i', $rawCover) ? $rawCover : asset(ltrim($rawCover, '/')));
                        $latestCh = $manhwa->chapters->first();
                        $latestChLabel = $latestCh
                            ? 'Ch. ' . (rtrim(rtrim((string) $latestCh->chapter_number, '0'), '.') ?: '0')
                            : ($manhwa->chapters_count . ' Ch');
                    @endphp

                    <div class="group flex flex-col rounded-2xl bg-[#0D1326] border border-slate-800/90 hover:border-sky-500/50 overflow-hidden transition">
                        <a href="{{ route('manhwa.show', $manhwa->slug) }}" class="block relative aspect-[3/4] bg-slate-900 overflow-hidden">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}"
                                     alt="{{ $manhwa->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center p-4 text-center text-slate-400 text-sm font-semibold">
                                    {{ $manhwa->title }}
                                </div>
                            @endif

                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-[#060913]/85 backdrop-blur border border-slate-700/70 text-[11px] font-semibold text-sky-300">
                                {{ $latestChLabel }}
                            </span>
                        </a>

                        <div class="p-3.5 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                                   class="block font-semibold text-sm text-white group-hover:text-sky-400 transition line-clamp-2">
                                    {{ $manhwa->title }}
                                </a>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ ucfirst($manhwa->status ?? 'Ongoing') }} • {{ $manhwa->chapters_count }} Chapter
                                </p>
                            </div>

                            <form method="POST" action="{{ route('bookmark.toggle') }}">
                                @csrf
                                <input type="hidden" name="manhwa_id" value="{{ $manhwa->id }}">
                                <button type="submit"
                                        class="w-full py-2 px-3 rounded-xl bg-red-950/50 hover:bg-red-900/60 border border-red-800/50 text-red-300 text-xs font-semibold transition cursor-pointer">
                                    Hapus dari Pustaka
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                {{ $bookmarks->links() }}
            </div>
        @endif
        @endguest
    </div>
@endsection
