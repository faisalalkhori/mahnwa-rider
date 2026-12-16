@extends('layouts.reader')

@section('title', 'Manhwa Riders - Baca Komik Online Terbaru')

@section('content')
    @php
        $resolveCover = function ($item) {
            $rawCover = trim((string) ($item->cover_image ?? ''));
            if ($rawCover === '') {
                return null;
            }
            return preg_match('#^https?://#i', $rawCover)
                ? $rawCover
                : asset(ltrim($rawCover, '/'));
        };

        $spotlightItems = ($featuredManhwas ?? $manhwas)
            ->take(15)
            ->map(function ($item) use ($resolveCover) {
                return [
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'rating' => number_format((float) ($item->rating ?? 8.5), 1),
                    'type' => $item->type ?? 'Manhwa',
                    'status' => $item->status ?? 'Ongoing',
                    'chapters_count' => (int) ($item->chapters_count ?? 0),
                    'cover' => $resolveCover($item),
                    'url' => route('manhwa.show', $item->slug),
                ];
            })
            ->values();

        $recommendSource = ($trendingManhwas ?? ($featuredManhwas ?? $manhwas))->take(10);

        $recommendItems = $recommendSource
            ->map(function ($item, $idx) use ($resolveCover) {
                $latestCh = $item->relationLoaded('chapters') ? $item->chapters->first() : null;
                $chLabel = $latestCh
                    ? ('Ch. ' . rtrim(rtrim((string) $latestCh->chapter_number, '0'), '.'))
                    : ((int) ($item->chapters_count ?? 0) . ' Ch');
                $timeLabel = ($latestCh && $latestCh->created_at)
                    ? $latestCh->created_at->diffForHumans(null, true)
                    : ($item->updated_at ? $item->updated_at->diffForHumans(null, true) : 'Baru');

                return [
                    'rank' => $idx + 1,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'chapters_count' => (int) ($item->chapters_count ?? 0),
                    'ch_label' => $chLabel,
                    'time_label' => $timeLabel,
                    'country' => strtoupper($item->country ?? 'KR'),
                    'cover' => $resolveCover($item),
                    'url' => route('manhwa.show', $item->slug),
                ];
            })
            ->values();
    @endphp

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

        @if (!request('q'))
            <!-- 1. HERO BANNER / SPOTLIGHT (Center-Focus Carousel, Max 15 Cards) -->
            @if ($spotlightItems->isNotEmpty())
                <section x-data="{
                            items: @js($spotlightItems).slice(0, 15),
                            active: 0,
                            timer: null,
                            init() {
                                if (this.items.length > 2) {
                                    this.active = Math.floor(this.items.length / 2);
                                }
                                this.startAutoplay();
                            },
                            startAutoplay() {
                                if (this.items.length <= 1) return;
                                this.stopAutoplay();
                                this.timer = setInterval(() => this.next(), 4500);
                            },
                            stopAutoplay() {
                                if (this.timer) clearInterval(this.timer);
                            },
                            prev() {
                                this.active = (this.active - 1 + this.items.length) % this.items.length;
                            },
                            next() {
                                this.active = (this.active + 1) % this.items.length;
                            },
                            offset(index) {
                                const total = this.items.length;
                                let diff = index - this.active;
                                if (diff > total / 2) diff -= total;
                                if (diff < -total / 2) diff += total;
                                return diff;
                            }
                         }" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()">

                    <div
                        class="relative overflow-hidden rounded-2xl bg-[#090d1a]/30 backdrop-blur-md border border-slate-800/40 pt-6 pb-5 sm:pt-8 sm:pb-6">
                        <!-- Ambient Background Glow (lebih halus) -->
                        <div class="absolute inset-0 opacity-10 blur-3xl pointer-events-none transition-all duration-500"
                            :style="items[active]?.cover ? `background-image: url('${items[active].cover}'); background-size: cover; background-position: center;` : ''">
                        </div>
                        <!-- Gradient tepi dibuat lebih lembut agar kartu samping tidak terlalu gelap -->
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-[#060913]/40 via-transparent to-[#060913]/40 z-10 pointer-events-none">
                        </div>

                        <!-- Track Cards -->
                        <div class="relative h-[320px] sm:h-[380px] flex items-center justify-center">
                            <template x-for="(item, index) in items" :key="item.slug">
                                <a :href="offset(index) === 0 ? item.url : '#'"
                                    @click.prevent="offset(index) === 0 ? window.location.href = item.url : (active = index)"
                                    x-show="Math.abs(offset(index)) <= 3"
                                    :style="`transform: translateX(${offset(index) * 195}px) scale(${offset(index) === 0 ? 1 : (Math.abs(offset(index)) === 1 ? 0.86 : 0.78)}); z-index: ${20 - Math.abs(offset(index))};`"
                                    :class="offset(index) === 0
                                        ? 'opacity-100 ring-2 ring-sky-400/70 shadow-2xl shadow-sky-500/20'
                                        : (Math.abs(offset(index)) === 1 ? 'opacity-90 hover:opacity-100' : 'opacity-65 hover:opacity-85')"
                                    class="group absolute w-48 sm:w-56 aspect-[2/3] rounded-xl overflow-hidden bg-cardbg border border-slate-700/80 transition-all duration-500 ease-out select-none">

                                    <!-- Cover Image -->
                                    <template x-if="item.cover">
                                        <img :src="item.cover" :alt="item.title"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </template>
                                    <template x-if="!item.cover">
                                        <img :src="`https://placehold.co/400x600/0d1323/38bdf8?text=${encodeURIComponent(item.title)}`"
                                            :alt="item.title" class="w-full h-full object-cover">
                                    </template>

                                    <!-- Overlay Gradient Bawah (lebih ringan agar cover tetap terang) -->
                                    <div :class="offset(index) === 0
                                            ? 'bg-gradient-to-t from-[#060913] via-[#060913]/30 to-transparent'
                                            : 'bg-gradient-to-t from-[#060913]/90 via-[#060913]/15 to-transparent'"
                                        class="absolute inset-0 transition-all duration-300">
                                    </div>

                                    <!-- Badge Kiri Atas -->
                                    <span
                                        class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-[10px] tracking-wide shadow-md shadow-sky-500/30"
                                        x-text="offset(index) === 0 ? 'SPOTLIGHT' : ('UP ' + item.chapters_count + ' Ch')">
                                    </span>

                                    <!-- Badge Kanan Atas (Rating) -->
                                    <span
                                        class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md bg-slate-950/80 backdrop-blur-sm text-cyan-300 font-bold text-[11px] flex items-center gap-1 border border-sky-500/30">
                                        ★ <span x-text="item.rating"></span>
                                    </span>

                                    <!-- Judul di Bawah Poster -->
                                    <div class="absolute bottom-3 inset-x-3 text-center">
                                        <h3 class="font-bold text-sm sm:text-base text-white line-clamp-2 group-hover:text-sky-400 transition"
                                            x-text="item.title"></h3>
                                        <p class="text-[11px] text-slate-300/90 mt-0.5" x-text="`${item.type} • ${item.status}`"></p>
                                    </div>
                                </a>
                            </template>
                        </div>

                        <!-- Pagination Dots (Maksimal 15) -->
                        <div class="relative z-30 mt-4 flex items-center justify-center gap-1.5" x-show="items.length > 1">
                            <template x-for="(item, idx) in items" :key="'dot-' + item.slug">
                                <button type="button" @click="active = idx" :aria-label="'Slide ' + (idx + 1)"
                                    :class="active === idx ? 'w-6 bg-sky-400' : 'w-2 bg-slate-600/80 hover:bg-slate-400'"
                                    class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>

                        <!-- Prev / Next Navigation -->
                        <button type="button" @click="prev()" aria-label="Sebelumnya"
                            class="absolute left-3 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-slate-950/80 hover:bg-sky-500 text-slate-200 hover:text-slate-950 border border-slate-700/80 flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <button type="button" @click="next()" aria-label="Berikutnya"
                            class="absolute right-3 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-slate-950/80 hover:bg-sky-500 text-slate-200 hover:text-slate-950 border border-slate-700/80 flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </section>
            @endif

            <!-- 2. REKOMENDASI & RANK (Horizontal Carousel, Max 10 Cards, Compact Size + Rata Kanan di Card #10) -->
            @if ($recommendItems->isNotEmpty())
                <section x-data="{
                            tab: 'rekomendasi',
                            items: @js($recommendItems).slice(0, 10),
                            startIdx: 0,
                            visibleCount: 6,
                            cardStepPx: 0,
                            maxScrollPx: 0,
                            updateLayout() {
                                if (window.innerWidth < 640) this.visibleCount = 3;
                                else if (window.innerWidth < 768) this.visibleCount = 4;
                                else this.visibleCount = 6;

                                const maxStart = Math.max(0, this.items.length - this.visibleCount);
                                if (this.startIdx > maxStart) this.startIdx = maxStart;

                                this.$nextTick(() => {
                                    const track = this.$refs.track;
                                    const firstCard = track?.querySelector('[data-peek-card]');
                                    const gap = 14;
                                    this.cardStepPx = firstCard ? (firstCard.offsetWidth + gap) : 0;

                                    if (track && track.parentElement) {
                                        this.maxScrollPx = Math.max(0, track.scrollWidth - track.parentElement.clientWidth);
                                    } else {
                                        this.maxScrollPx = Math.max(0, maxStart * this.cardStepPx);
                                    }
                                });
                            },
                            maxStart() {
                                return Math.max(0, this.items.length - this.visibleCount);
                            },
                            currentShiftPx() {
                                if (!this.cardStepPx || this.items.length <= this.visibleCount) return 0;

                                if (this.startIdx >= this.maxStart()) {
                                    return this.maxScrollPx;
                                }

                                return Math.min(this.maxScrollPx, this.startIdx * this.cardStepPx);
                            },
                            init() {
                                this.updateLayout();
                                window.addEventListener('resize', () => this.updateLayout());
                            },
                            prev() {
                                if (this.startIdx > 0) this.startIdx--;
                            },
                            next() {
                                if (this.startIdx < this.maxStart()) this.startIdx++;
                            }
                         }" class="space-y-4">

                    {{-- Tab Filter --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="tab = 'rekomendasi'; startIdx = 0; updateLayout()"
                            :class="tab === 'rekomendasi' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                            class="px-4 py-2 rounded-lg text-xs sm:text-sm transition flex items-center gap-1.5">
                            Rekomendasi
                        </button>
                        <button type="button" @click="tab = 'harian'; startIdx = 0; updateLayout()"
                            :class="tab === 'harian' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                            class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                            Rank Harian
                        </button>
                        <button type="button" @click="tab = 'mingguan'; startIdx = 0; updateLayout()"
                            :class="tab === 'mingguan' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                            class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                            Rank Mingguan
                        </button>
                        <button type="button" @click="tab = 'alltime'; startIdx = 0; updateLayout()"
                            :class="tab === 'alltime' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold shadow-md shadow-sky-500/25' : 'bg-cardbg text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700'"
                            class="px-4 py-2 rounded-lg text-xs sm:text-sm transition">
                            Rank All Time
                        </button>
                    </div>

                    {{-- Track Horizontal (Compact Card, Intipan Kanan Saat Geser, Rata Kanan Persis di Card #10) --}}
                    <div class="relative overflow-hidden">
                        <div x-ref="track"
                             :style="`transform: translateX(-${currentShiftPx()}px)`"
                             class="flex gap-3.5 transition-transform duration-300 ease-out">
                            <template x-for="comic in items" :key="comic.slug">
                                <a :href="comic.url"
                                   data-peek-card
                                   class="group block shrink-0 w-[calc((100%-1.75rem)/3.28)] sm:w-[calc((100%-2.625rem)/4.28)] md:w-[calc((100%-4.375rem)/6.28)]">
                                    <div
                                        class="relative rounded-xl overflow-hidden bg-cardbg border border-slate-800/80 group-hover:border-sky-500/50 aspect-[2/3] mb-2 transition">
                                        <img :src="comic.cover || `https://placehold.co/400x600/0d1323/38bdf8?text=${encodeURIComponent(comic.title)}`"
                                            :alt="comic.title"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                        <span
                                            class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded bg-sky-500 text-white font-extrabold text-[9px] tracking-wider shadow shadow-sky-500/30"
                                            x-text="comic.chapters_count > 1 ? ('UP ' + comic.chapters_count + ' Ch') : 'BARU'">
                                        </span>

                                        <span
                                            class="absolute bottom-1.5 right-1.5 px-1.5 py-0.5 rounded bg-slate-950/85 text-cyan-300 font-bold text-[9px] border border-slate-700"
                                            x-text="comic.country">
                                        </span>
                                    </div>

                                    <div class="flex items-start gap-1.5 min-w-0">
                                        <span
                                            class="text-xs sm:text-sm font-black text-sky-400 leading-snug shrink-0"
                                            x-text="comic.rank"></span>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-semibold text-xs text-slate-100 truncate group-hover:text-sky-400 transition"
                                                x-text="comic.title"></h4>
                                            <p class="text-[10px] text-slate-400 mt-0.5 truncate"
                                                x-text="`${comic.ch_label} • ${comic.time_label}`"></p>
                                        </div>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </div>

                    {{-- Tombol Navigasi Bawah (< dan >) --}}
                    <div class="flex items-center justify-center gap-2 pt-1">
                        <button type="button" @click="prev()" :disabled="startIdx === 0"
                            :class="startIdx === 0 ? 'opacity-35 cursor-not-allowed' : 'hover:bg-slate-800 hover:text-white'"
                            aria-label="Sebelumnya"
                            class="w-7 h-7 rounded-md bg-cardbg border border-slate-800 text-slate-300 flex items-center justify-center transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <button type="button" @click="next()" :disabled="startIdx >= maxStart()"
                            :class="startIdx >= maxStart() ? 'opacity-35 cursor-not-allowed' : 'hover:bg-slate-800 hover:text-white'"
                            aria-label="Berikutnya"
                            class="w-7 h-7 rounded-md bg-cardbg border border-slate-800 text-slate-300 flex items-center justify-center transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </section>
            @endif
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
                    Total: <span class="text-sky-400 font-semibold">{{ $manhwas->total() ?? $manhwas->count() }}</span>
                    Judul
                </span>
            </div>

            <!-- Grid Kartu Komik + 2 Baris Chapter Terbaru (Compact 6 Columns on Desktop) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5">
                @if ($manhwas->count() > 0)
                    @foreach ($manhwas as $manhwa)
                        @php $manhwaCover = $resolveCover($manhwa); @endphp
                        <div x-show="filterType === 'all' || filterType === '{{ $manhwa->type ?? 'Manhwa' }}'"
                            class="flex flex-col">
                            <!-- Poster -->
                            <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                                class="group relative rounded-xl overflow-hidden bg-cardbg border border-slate-800/80 hover:border-sky-500/50 aspect-[2/3] mb-2 transition">
                                <img src="{{ $manhwaCover ?: 'https://placehold.co/400x600/0d1323/38bdf8?text=' . urlencode($manhwa->title) }}"
                                    alt="{{ $manhwa->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                <span
                                    class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded bg-sky-500 text-white font-extrabold text-[9px] tracking-wider shadow shadow-sky-500/30">
                                    BARU
                                </span>
                                <span
                                    class="absolute bottom-1.5 right-1.5 px-1.5 py-0.5 rounded bg-slate-950/85 text-cyan-300 font-bold text-[9px] border border-slate-700">
                                    {{ strtoupper($manhwa->country ?? 'KR') }}
                                </span>
                            </a>

                            <!-- Judul Komik -->
                            <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                                class="font-semibold text-xs sm:text-sm text-slate-100 hover:text-sky-400 line-clamp-1 mb-1.5 transition">
                                {{ $manhwa->title }}
                            </a>

                            <!-- 2 Baris Chapter Terbaru -->
                            <div class="space-y-1 mt-auto">
                                @if ($manhwa->relationLoaded('chapters') && $manhwa->chapters->count() > 0)
                                    @foreach ($manhwa->chapters->take(2) as $ch)
                                        <a href="{{ route('manhwa.read', ['slug' => $manhwa->slug, 'chapterNumber' => $ch->chapter_number]) }}"
                                            class="flex items-center justify-between px-2 py-1 rounded-md bg-cardbg hover:bg-cardhover border border-slate-800/80 hover:border-sky-500/40 text-[11px] transition group">
                                            <span class="text-slate-300 group-hover:text-sky-400 font-medium">Ch.
                                                {{ $ch->chapter_number }}</span>
                                            <span
                                                class="text-[10px] text-slate-500">{{ $ch->created_at ? $ch->created_at->diffForHumans(null, true) : 'Baru' }}</span>
                                        </a>
                                    @endforeach
                                @else
                                    <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                                        class="flex items-center justify-between px-2 py-1 rounded-md bg-cardbg hover:bg-cardhover border border-slate-800/80 hover:border-sky-500/40 text-[11px] transition group">
                                        <span class="text-slate-400 group-hover:text-sky-400">{{ $manhwa->chapters_count ?? 0 }}
                                            Ch</span>
                                        <span class="text-[10px] text-sky-400 font-medium">Lihat ›</span>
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