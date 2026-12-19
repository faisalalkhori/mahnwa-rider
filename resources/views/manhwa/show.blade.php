@extends('layouts.reader')

@section('title', $manhwa->title . ' — Manhwa Riders')

@section('content')
@php
    $chapters = $manhwa->chapters;
    $firstChapter = $chapters->last();
    $latestChapter = $chapters->first();
    $formatCh = fn($num) => rtrim(rtrim((string) $num, '0'), '.');

    $rawCover = trim((string) ($manhwa->cover_image ?? ''));

    if ($rawCover === '') {
        $coverUrl = null;
    } elseif (preg_match('#^https?://#i', $rawCover)) {
        $coverUrl = $rawCover;
    } else {
        $coverUrl = asset(ltrim($rawCover, '/'));
    }
@endphp

<div class="relative min-h-screen pb-16"
     x-data="{
        search: '',
        sortOrder: 'desc',
        expandedSynopsis: false
     }">

    {{-- Blurred Backdrop Header --}}
    <div class="relative overflow-hidden border-b border-slate-800/80 bg-[#060913]">
        @if($coverUrl)
            <div class="absolute inset-0 opacity-20 blur-2xl scale-110 pointer-events-none"
                 style="background-image: url('{{ $coverUrl }}'); background-size: cover; background-position: center;">
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#060913] via-[#060913]/85 to-[#060913]/60"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-6 pb-10">
            {{-- Breadcrumb --}}
            <div class="mb-6">
                <a href="{{ route('manhwa.index') }}"
                   class="inline-flex items-center gap-2 text-base text-slate-400 hover:text-sky-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Katalog
                </a>
            </div>

            {{-- Main Info Grid --}}
            <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
                {{-- Cover Poster & Bookmark Button --}}
                <div class="w-44 sm:w-52 md:w-60 shrink-0 mx-auto md:mx-0 space-y-3">
                    <div class="relative aspect-[3/4] rounded-xl overflow-hidden border border-slate-700/70 shadow-2xl shadow-sky-950/30 bg-slate-900">
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}"
                                 alt="{{ $manhwa->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center p-4 text-center text-slate-400 text-base font-semibold">
                                {{ $manhwa->title }}
                            </div>
                        @endif
                    </div>

                    @auth
                        <form method="POST" action="{{ route('bookmark.toggle') }}">
                            @csrf
                            <input type="hidden" name="manhwa_id" value="{{ $manhwa->id }}">
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl border text-base font-semibold flex items-center justify-center gap-2.5 transition cursor-pointer {{ ($isBookmarked ?? false) ? 'bg-sky-500/15 hover:bg-sky-500/25 text-sky-300 border-sky-500/50' : 'bg-slate-900/90 hover:bg-sky-500/15 text-slate-200 hover:text-sky-300 border-slate-700/80 hover:border-sky-500/50' }}">
                                <svg class="w-5 h-5 shrink-0 {{ ($isBookmarked ?? false) ? 'text-sky-400' : '' }}"
                                     fill="{{ ($isBookmarked ?? false) ? 'currentColor' : 'none' }}"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                <span>{{ ($isBookmarked ?? false) ? 'Tersimpan di Pustaka' : 'Bookmark' }}</span>
                            </button>
                        </form>
                    @else
                        <button type="button"
                                onclick="window.openLoginRequiredModal && window.openLoginRequiredModal()"
                                class="w-full py-3 px-4 rounded-xl bg-slate-900/90 hover:bg-sky-500/15 text-slate-200 hover:text-sky-300 border border-slate-700/80 hover:border-sky-500/50 text-base font-semibold flex items-center justify-center gap-2.5 transition cursor-pointer">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            <span>Bookmark</span>
                        </button>
                    @endauth
                </div>

                {{-- Metadata & Sinopsis --}}
                <div class="flex-1 text-center md:text-left space-y-4">
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        @php
                            $statusLower = strtolower($manhwa->status ?? '');
                            $badgeStyle = match($statusLower) {
                                'ongoing', 'berlangsung' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                'completed', 'selesai', 'tamat' => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                                default => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-semibold uppercase tracking-wider border {{ $badgeStyle }}">
                            {{ $manhwa->status ?? 'Unknown' }}
                        </span>

                        <span class="px-3 py-1 rounded-full text-sm font-medium bg-slate-800/90 text-slate-300 border border-slate-700/70">
                            {{ $chapters->count() }} Chapter
                        </span>

                        @if(isset($manhwa->views))
                            <span class="px-3 py-1 rounded-full text-sm font-medium bg-slate-800/90 text-slate-300 border border-slate-700/70">
                                {{ number_format($manhwa->views) }} Views
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <div>
                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white tracking-tight">
                            {{ $manhwa->title }}
                        </h1>
                        @if(!empty($manhwa->alternative_title))
                            <p class="text-base text-slate-400 mt-1.5">{{ $manhwa->alternative_title }}</p>
                        @endif
                    </div>

                    {{-- Author --}}
                    <div class="text-base text-slate-300">
                        <span class="text-slate-500">Penulis:</span>
                        <span class="font-medium text-sky-300">{{ $manhwa->author ?? 'Tidak diketahui' }}</span>
                    </div>

                    {{-- Action Buttons --}}
                    @if($chapters->isNotEmpty())
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 pt-1">
                            @if($firstChapter)
                                <a href="{{ route('manhwa.read', [$manhwa->slug, $firstChapter->chapter_number]) }}"
                                   class="px-5 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-base transition shadow-lg shadow-sky-500/20">
                                    Baca Chapter {{ $formatCh($firstChapter->chapter_number) }}
                                </a>
                            @endif

                            @if($latestChapter && $latestChapter->id !== $firstChapter?->id)
                                <a href="{{ route('manhwa.read', [$manhwa->slug, $latestChapter->chapter_number]) }}"
                                   class="px-5 py-3 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-white font-medium text-base border border-slate-700 transition">
                                    Chapter Terbaru ({{ $formatCh($latestChapter->chapter_number) }})
                                </a>
                            @endif
                        </div>
                    @endif

                    {{-- Synopsis --}}
                    <div class="pt-2">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Sinopsis</h2>
                        <p class="text-base sm:text-lg text-slate-300 leading-relaxed"
                           :class="expandedSynopsis ? '' : 'line-clamp-4'">
                            {{ $manhwa->synopsis ?? 'Belum ada sinopsis untuk manhwa ini.' }}
                        </p>
                        @if(strlen($manhwa->synopsis ?? '') > 260)
                            <button type="button"
                                    @click="expandedSynopsis = !expandedSynopsis"
                                    class="mt-1.5 text-sm font-medium text-sky-400 hover:text-sky-300">
                                <span x-text="expandedSynopsis ? 'Sembunyikan' : 'Baca selengkapnya'"></span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chapter List Section --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-8">
        <div class="bg-[#0b1021]/90 border border-slate-800/80 rounded-2xl p-5 sm:p-6">
            {{-- Header & Controls --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-800/80">
                <div>
                    <h2 class="text-xl font-bold text-white">Daftar Chapter</h2>
                    <p class="text-sm text-slate-400 mt-0.5">Total {{ $chapters->count() }} episode tersedia</p>
                </div>

                <div class="flex items-center gap-2.5">
                    {{-- Search Chapter --}}
                    <div class="relative flex-1 sm:w-56">
                        <input type="text"
                               x-model="search"
                               placeholder="Cari nomor chapter..."
                               class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-[#060913] border border-slate-800 text-base text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Sort Button --}}
                    <button type="button"
                            @click="sortOrder = sortOrder === 'desc' ? 'asc' : 'desc'"
                            class="px-3.5 py-2.5 rounded-xl bg-[#060913] border border-slate-800 hover:border-sky-500/50 text-sm font-medium text-slate-300 flex items-center gap-1.5 transition shrink-0">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                        </svg>
                        <span x-text="sortOrder === 'desc' ? 'Terbaru' : 'Terlama'"></span>
                    </button>
                </div>
            </div>

            {{-- Chapters Container --}}
            @if($chapters->isEmpty())
                <div class="py-12 text-center text-slate-400 text-base">
                    Belum ada chapter yang diunggah untuk manhwa ini.
                </div>
            @else
                <div class="mt-4 flex gap-2.5 max-h-[540px] overflow-y-auto pr-1"
                     :class="sortOrder === 'desc' ? 'flex-col' : 'flex-col-reverse'">
                  @foreach ($chapters as $chapter)
                        @php
                            $rawNum = rtrim(rtrim((string) $chapter->chapter_number, '0'), '.');
                            $cleanNumber = $rawNum === '' ? '0' : $rawNum;
                            $titleText = strtolower($chapter->title ?? '');
                        @endphp
                        <a href="{{ route('manhwa.read', [$manhwa->slug, $chapter->chapter_number]) }}"
                           data-num="{{ $cleanNumber }}"
                           data-title="{{ $titleText }}"
                           x-show="(() => {
                               const q = search.trim().toLowerCase();
                               if (!q) return true;
                               if (/^\d+(\.\d+)?$/.test(q)) {
                                   return $el.dataset.num === q || $el.dataset.num.startsWith(q + '.');
                               }
                               return $el.dataset.num.includes(q) || $el.dataset.title.includes(q);
                           })()"
                           class="group flex items-center justify-between p-3.5 rounded-xl bg-[#060913]/80 hover:bg-sky-500/10 border border-slate-800/80 hover:border-sky-500/40 transition-all">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900 group-hover:bg-sky-500/20 text-sky-400 font-semibold text-sm border border-slate-800 group-hover:border-sky-500/30 shrink-0">
                                    Ch. {{ $cleanNumber }}
                                </span>
                                <span class="text-base font-medium text-slate-200 group-hover:text-white truncate">
                                    {{ $chapter->title ?: 'Chapter ' . $cleanNumber }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3 shrink-0 ml-3">
                                @if($chapter->created_at)
                                    <span class="hidden sm:inline text-sm text-slate-500">
                                        {{ $chapter->created_at->diffForHumans() }}
                                    </span>
                                @endif
                                <svg class="w-4 h-4 text-slate-600 group-hover:text-sky-400 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection