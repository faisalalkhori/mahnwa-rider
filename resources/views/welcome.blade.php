@extends('layouts.reader')

@section('title', 'Manhwa Riders - Baca Komik Online Terbaru')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-12">

    <!-- 1. HERO BANNER / SPOTLIGHT (Coverflow Style) -->
    <section>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 items-center">
            @foreach($manhwas->take(5) as $index => $item)
                @php
                    // Kartu tengah (index 2) dibuat lebih menonjol seperti referensi
                    $isCenter = ($index === 2);
                @endphp
                <a href="{{ url('/manhwa/' . ($item->slug ?? $item->id)) }}" 
                   class="group relative rounded-xl overflow-hidden bg-zinc-900 border {{ $isCenter ? 'border-amber-500/70 shadow-2xl shadow-amber-500/10 md:scale-105 z-10' : 'border-zinc-800/80 opacity-85 hover:opacity-100' }} transition-all duration-300 aspect-[2/3]">
                    
                    <!-- Cover Image -->
                    <img src="{{ $item->cover_image ?? 'https://placehold.co/400x600/18181b/f59e0b?text=' . urlencode($item->title) }}" 
                         alt="{{ $item->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <!-- Overlay Gradient Bawah -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-transparent"></div>

                    <!-- Badge Kiri Atas (UP / BARU) -->
                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded bg-amber-500 text-black font-extrabold text-[11px] shadow">
                        {{ $isCenter ? 'SPOTLIGHT' : 'UP ' . ($item->chapters_count ?? '1') . ' Ch' }}
                    </span>

                    <!-- Badge Kanan Atas (Rating) -->
                    <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded bg-black/75 backdrop-blur-sm text-amber-400 font-bold text-[11px] flex items-center gap-1 border border-zinc-700/60">
                        ★ {{ $item->rating ?? '8.5' }}
                    </span>

                    <!-- Judul di Bawah Poster -->
                    <div class="absolute bottom-3 inset-x-3 text-center">
                        <h3 class="font-bold text-sm sm:text-base text-white line-clamp-2 group-hover:text-amber-400 transition">
                            {{ $item->title }}
                        </h3>
                        <p class="text-[11px] text-zinc-400 mt-0.5">
                            {{ $item->type ?? 'Manhwa' }} • {{ $item->status ?? 'Ongoing' }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 2. TRENDING / POPULER (Dengan Tab Filter Periode & Nomor Rank Emas) -->
    <section x-data="{ tab: 'rekomendasi' }" class="space-y-4">
        <!-- Tab Filter -->
        <div class="flex flex-wrap items-center gap-2">
            <button @click="tab = 'rekomendasi'" 
                    :class="tab === 'rekomendasi' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition flex items-center gap-1.5">
                 Rekomendasi
            </button>
            <button @click="tab = 'harian'" 
                    :class="tab === 'harian' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                 Rank Harian
            </button>
            <button @click="tab = 'mingguan'" 
                    :class="tab === 'mingguan' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                 Rank Mingguan
            </button>
            <button @click="tab = 'alltime'" 
                    :class="tab === 'alltime' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                 Rank All Time
            </button>
        </div>

        <!-- Grid Kartu Trending -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach($manhwas->take(5) as $idx => $comic)
                <a href="{{ url('/manhwa/' . ($comic->slug ?? $comic->id)) }}" class="group block">
                    <div class="relative rounded-xl overflow-hidden bg-zinc-900 border border-zinc-800/80 aspect-[2/3] mb-2.5">
                        <img src="{{ $comic->cover_image ?? 'https://placehold.co/400x600/18181b/e4e4e7?text=' . urlencode($comic->title) }}" 
                             alt="{{ $comic->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        
                        <!-- Badge BARU -->
                        <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-amber-500 text-black font-extrabold text-[10px]">
                            BARU
                        </span>

                        <!-- Badge Negara (Pojok Kanan Bawah) -->
                        <span class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded bg-black/80 text-white font-bold text-[10px] border border-zinc-700">
                            {{ strtoupper($comic->country ?? 'KR') }}
                        </span>
                    </div>

                    <!-- Nomor Peringkat Emas + Judul -->
                    <div class="flex items-start gap-2.5">
                        <span class="text-xl font-black text-amber-500 leading-none mt-0.5">{{ $idx + 1 }}</span>
                        <div class="min-w-0">
                            <h4 class="font-semibold text-sm text-zinc-100 truncate group-hover:text-amber-400 transition">
                                {{ $comic->title }}
                            </h4>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                Ch. {{ $comic->chapters_count ?? 0 }} • Baru saja
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 3. UPDATE TERBARU (Latest Releases dengan 2 Baris Chapter) -->
    <section x-data="{ filterType: 'all' }" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <!-- Tab Tipe Negara -->
            <div class="flex flex-wrap items-center gap-2">
                <button @click="filterType = 'all'" 
                        :class="filterType === 'all' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    Semua Update
                </button>
                <button @click="filterType = 'Manhwa'" 
                        :class="filterType === 'Manhwa' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇰🇷 Manhwa
                </button>
                <button @click="filterType = 'Manhua'" 
                        :class="filterType === 'Manhua' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇨🇳 Manhua
                </button>
                <button @click="filterType = 'Manga'" 
                        :class="filterType === 'Manga' ? 'bg-amber-500 text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm transition">
                    🇯🇵 Manga
                </button>
            </div>

            <a href="{{ url('/comics') }}" class="text-xs font-semibold text-amber-400 hover:text-amber-300 transition">
                Lihat Semua Katalog →
            </a>
        </div>

        <!-- Grid Kartu Komik + 2 Baris Chapter Terbaru -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @forelse($manhwas as $comic)
                <div x-show="filterType === 'all' || filterType === '{{ $comic->type ?? 'Manhwa' }}'" class="flex flex-col">
                    <!-- Poster -->
                    <a href="{{ url('/manhwa/' . ($comic->slug ?? $comic->id)) }}" class="group relative rounded-xl overflow-hidden bg-zinc-900 border border-zinc-800/80 aspect-[2/3] mb-2">
                        <img src="{{ $comic->cover_image ?? 'https://placehold.co/400x600/18181b/e4e4e7?text=' . urlencode($comic->title) }}" 
                             alt="{{ $comic->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        
                        <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-amber-500 text-black font-extrabold text-[10px]">
                            BARU
                        </span>
                        <span class="absolute bottom-2 right-2 px-1.5 py-0.5 rounded bg-black/80 text-white font-bold text-[10px] border border-zinc-700">
                            {{ strtoupper($comic->country ?? 'KR') }}
                        </span>
                    </a>

                    <!-- Judul Komik -->
                    <a href="{{ url('/manhwa/' . ($comic->slug ?? $comic->id)) }}" class="font-semibold text-sm text-zinc-100 hover:text-amber-400 line-clamp-1 mb-2 transition">
                        {{ $comic->title }}
                    </a>

                    <!-- 2 Baris Chapter Terbaru (Sesuai Referensi) -->
                    <div class="space-y-1.5 mt-auto">
                        @if(isset($comic->chapters) && $comic->chapters->count() > 0)
                            @foreach($comic->chapters->take(2) as $ch)
                                <a href="{{ url('/read/' . ($comic->slug ?? $comic->id) . '/' . ($ch->slug ?? $ch->id)) }}" 
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded-md bg-zinc-900/90 hover:bg-zinc-800 border border-zinc-800/80 text-xs transition group">
                                    <span class="text-zinc-300 group-hover:text-amber-400 font-medium">Chapter {{ $ch->chapter_number ?? $ch->number }}</span>
                                    <span class="text-[11px] text-zinc-500">{{ $ch->created_at ? $ch->created_at->diffForHumans(null, true) : 'Baru' }}</span>
                                </a>
                            @endforeach
                        @else
                            <div class="px-2.5 py-1.5 rounded-md bg-zinc-900/60 border border-zinc-800/50 text-[11px] text-zinc-500 text-center">
                                Belum ada chapter
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-zinc-500 text-sm">
                    Belum ada data komik di database.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection