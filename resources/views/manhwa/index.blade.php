@extends('layouts.reader')

@section('title', 'Manhwa Riders - Baca Komik Online Terbaru')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-12">

    <!-- Indikator Hasil Pencarian -->
    @if (request('q'))
        <div class="flex items-center justify-between bg-slate-900/90 border border-sky-500/40 rounded-xl px-4 py-3">
            <p class="text-sm text-slate-300">
                Menampilkan hasil pencarian untuk: <span class="font-bold text-sky-400">"{{ request('q') }}"</span>
            </p>
            <a href="{{ route('manhwa.index') }}" class="text-xs text-slate-400 hover:text-white underline">
                Hapus pencarian
            </a>
        </div>
    @endif

    <!-- 1. HERO BANNER / SPOTLIGHT (Coverflow Style) -->
    @if (!request('q') && $manhwas->count() > 0)
    <section>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 items-center">
            @foreach ($manhwas->take(5) as $index => $item)
                @php
                    $isCenter = ($index === 2 || ($manhwas->count() < 3 && $index === 0));
                @endphp
                <a href="{{ route('manhwa.show', $item->slug) }}" 
                   class="group relative rounded-xl overflow-hidden bg-cardbg border {{ $isCenter ? 'border-sky-400/70 shadow-2xl shadow-sky-500/20 md:scale-105 z-10' : 'border-slate-800/80 opacity-85 hover:opacity-100 hover:border-sky-500/40' }} transition-all duration-300 aspect-[2/3]">
                    
                    <!-- Cover Image -->
                    <img src="{{ $item->cover_image ?: 'https://placehold.co/400x600/0d1323/38bdf8?text=' . urlencode($item->title) }}" 
                         alt="{{ $item->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <!-- Overlay Gradient Bawah -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#060913] via-[#060913]/30 to-transparent"></div>

                    <!-- Badge Kiri Atas -->
                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-[10px] tracking-wide shadow-md shadow-sky-500/30">
                        {{ $isCenter ? 'SPOTLIGHT' : 'UP ' . ($item->chapters_count ?? 0) . ' Ch' }}
                    </span>

                    <!-- Badge Kanan Atas (Rating) -->
                    <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md bg-slate-950/80 backdrop-blur-sm text-cyan-300 font-bold text-[11px] flex items-center gap-1 border border-sky-500/30">
                        ★ {{ $item->rating ?? '8.5' }}
                    </span>

                    <!-- Judul di Bawah Poster -->
                    <div class="absolute bottom-3 inset-x-3 text-center">
                        <h3 class="font-bold text-sm sm:text-base text-white line-clamp-2 group-hover:text-sky-400 transition">
                            {{ $item->title }}
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            {{ $item->type ?? 'Manhwa' }} • {{ $item->status ?? 'Ongoing' }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 2. TRENDING / POPULER -->
    <section x-data="{ tab: 'rekomendasi' }" class="space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <button @click="tab = 'rekomendasi'" 
                    :class="tab === 'rekomendasi' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition flex items-center gap-1.5">
                Rekomendasi
            </button>
            <button @click="tab = 'harian'" 
                    :class="tab === 'harian' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                Rank Harian
            </button>
            <button @click="tab = 'mingguan'" 
                    :class="tab === 'mingguan' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                Rank Mingguan
            </button>
            <button @click="tab = 'alltime'" 
                    :class="tab === 'alltime' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                Rank All Time
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach ($manhwas->take(5) as $idx => $comic)
                <a href="{{ route('manhwa.show', $comic->slug) }}" class="group block">
                    <div class="relative rounded-xl overflow-hidden bg-cardbg border border-slate-800/80 group-hover:border-sky-500/50 aspect-[2/3] mb-2.5 transition">
                        <img src="{{ $comic->cover_image ?: 'https://placehold.co/400x600/0d1323/38bdf8?text=' . urlencode($comic->title) }}" 
                             alt="{{ $comic->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        
                        <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-sky-500 text-white font-extrabold text-[10px] tracking-wider shadow shadow-sky-500/30">
                            BARU
                        </span>

                        <span class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded bg-slate-950/85 text-cyan-300 font-bold text-[10px] border border-slate-700">
                            {{ strtoupper($comic->country ?? 'KR') }}
                        </span>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <span class="text-xl font-black text-transparent bg-clip-text bg-gradient-to-b from-cyan-300 to-blue-500 leading-none mt-0.5">{{ $idx + 1 }}</span>
                        <div class="min-w-0">
                            <h4 class="font-semibold text-sm text-slate-100 truncate group-hover:text-sky-400 transition">
                                {{ $comic->title }}
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $comic->chapters_count ?? 0 }} Chapter
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 3. UPDATE TERBARU & KATALOG MANHWA -->
    <section id="katalog" x-data="{ filterType: 'all' }" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <!-- Tab Tipe Negara -->
            <div class="flex flex-wrap items-center gap-2">
                <button @click="filterType = 'all'" 
                        :class="filterType === 'all' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    Semua Update
                </button>
                <button @click="filterType = 'Manhwa'" 
                        :class="filterType === 'Manhwa' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇰🇷 Manhwa
                </button>
                <button @click="filterType = 'Manhua'" 
                        :class="filterType === 'Manhua' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇨🇳 Manhua
                </button>
                <button @click="filterType = 'Manga'" 
                        :class="filterType === 'Manga' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇯🇵 Manga
                </button>
            </div>

            <span class="text-xs text-slate-500">
                Total: <span class="text-sky-400 font-semibold">{{ $manhwas->total() ?? $manhwas->count() }}</span> Judul
            </span>
        </div>

        <!-- Grid Kartu Komik + 2 Baris Chapter Terbaru -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @if ($manhwas->count() > 0)
                @foreach ($manhwas as $manhwa)
                    <div x-show="filterType === 'all' || filterType === '{{ $manhwa->type ?? 'Manhwa' }}'" class="flex flex-col">
                        <!-- Poster -->
                        <a href="{{ route('manhwa.show', $manhwa->slug) }}" class="group relative rounded-xl overflow-hidden bg-cardbg border border-slate-800/80 hover:border-sky-500/50 aspect-[2/3] mb-2 transition">
                            <img src="{{ $manhwa->cover_image ?: 'https://placehold.co/400x600/0d1323/38bdf8?text=' . urlencode($manhwa->title) }}" 
                                 alt="{{ $manhwa->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            
                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-sky-500 text-white font-extrabold text-[10px] tracking-wider shadow shadow-sky-500/30">
                                BARU
                            </span>
                            <span class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded bg-slate-950/85 text-cyan-300 font-bold text-[10px] border border-slate-700">
                                {{ strtoupper($manhwa->country ?? 'KR') }}
                            </span>
                        </a>

                        <!-- Judul Komik -->
                        <a href="{{ route('manhwa.show', $manhwa->slug) }}" class="font-semibold text-sm text-slate-100 hover:text-sky-400 line-clamp-1 mb-2 transition">
                            {{ $manhwa->title }}
                        </a>

                        <!-- 2 Baris Chapter Terbaru -->
                        <div class="space-y-1.5 mt-auto">
                            @if ($manhwa->relationLoaded('chapters') && $manhwa->chapters->count() > 0)
                                @foreach ($manhwa->chapters->take(2) as $ch)
                                    <a href="{{ route('manhwa.read', ['slug' => $manhwa->slug, 'chapterNumber' => $ch->chapter_number]) }}" 
                                       class="flex items-center justify-between px-2.5 py-1.5 rounded-md bg-cardbg hover:bg-cardhover border border-slate-800/80 hover:border-sky-500/40 text-xs transition group">
                                        <span class="text-slate-300 group-hover:text-sky-400 font-medium">Chapter {{ $ch->chapter_number }}</span>
                                        <span class="text-[11px] text-slate-500">{{ $ch->created_at ? $ch->created_at->diffForHumans(null, true) : 'Baru' }}</span>
                                    </a>
                                @endforeach
                            @else
                                <a href="{{ route('manhwa.show', $manhwa->slug) }}" 
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded-md bg-cardbg hover:bg-cardhover border border-slate-800/80 hover:border-sky-500/40 text-xs transition group">
                                    <span class="text-slate-400 group-hover:text-sky-400">Total {{ $manhwa->chapters_count ?? 0 }} Chapter</span>
                                    <span class="text-[11px] text-sky-400 font-medium">Lihat ›</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-full text-center py-12 text-slate-500 text-sm">
                    Belum ada data manhwa.
                </div>
            @endif
        </div>

        <!-- Pagination Laravel -->
        <div class="pt-6">
            {{ $manhwas->links() }}
        </div>
    </section>

</div>
@endsection