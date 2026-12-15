<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $formatNum = function($num) {
            $val = rtrim(rtrim((string) $num, '0'), '.');
            return $val === '' ? '0' : $val;
        };
        $cleanCh = $formatNum($chapter->chapter_number);
        $allChapters = $manhwa->chapters()->orderBy('chapter_number', 'desc')->get();
    @endphp
    <title>{{ $manhwa->title }} — Chapter {{ $cleanCh }} | Manhwa Riders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Custom scrollbar untuk dropdown chapter */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #060913; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 9999px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #38bdf8; }
    </style>
</head>
<body class="bg-[#060913] text-slate-200 antialiased selection:bg-sky-500 selection:text-slate-950"
      x-data="{
          showBars: true,
          readerWidth: 'max-w-3xl',
          chapterMenuOpen: false,
          settingsOpen: false,
          reportOpen: false,
          chapterSearch: '',
          bookmarked: false,
          copied: false,
          autoScrolling: false,
          scrollSpeed: 2,
          scrollInterval: null,
          atBottom: false,

          init() {
              const saved = JSON.parse(localStorage.getItem('mr_bookmarks') || '[]');
              this.bookmarked = saved.includes('{{ $manhwa->slug }}');
              window.addEventListener('scroll', () => {
                  this.atBottom = (window.innerHeight + window.scrollY) >= (document.body.offsetHeight - 300);
              });
          },
          toggleBookmark() {
              let saved = JSON.parse(localStorage.getItem('mr_bookmarks') || '[]');
              if (this.bookmarked) {
                  saved = saved.filter(s => s !== '{{ $manhwa->slug }}');
                  this.bookmarked = false;
              } else {
                  saved.push('{{ $manhwa->slug }}');
                  this.bookmarked = true;
              }
              localStorage.setItem('mr_bookmarks', JSON.stringify(saved));
          },
          shareChapter() {
              navigator.clipboard.writeText(window.location.href);
              this.copied = true;
              setTimeout(() => this.copied = false, 2200);
          },
          toggleAutoScroll() {
              if (this.autoScrolling) {
                  clearInterval(this.scrollInterval);
                  this.autoScrolling = false;
              } else {
                  this.autoScrolling = true;
                  this.scrollInterval = setInterval(() => {
                      window.scrollBy(0, this.scrollSpeed);
                      if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                          clearInterval(this.scrollInterval);
                          this.autoScrolling = false;
                      }
                  }, 16);
              }
          },
          jumpScroll() {
              if (this.atBottom) {
                  window.scrollTo({ top: 0, behavior: 'smooth' });
              } else {
                  window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
              }
          },
          scrollToComments() {
              const el = document.getElementById('comments-section');
              if (el) el.scrollIntoView({ behavior: 'smooth' });
          }
      }">

    {{-- Toast Notifikasi Copy Link --}}
    <div x-show="copied"
         x-transition
         style="display: none;"
         class="fixed top-20 right-5 z-[60] px-4 py-2.5 rounded-xl bg-sky-500 text-slate-950 font-semibold text-xs shadow-xl shadow-sky-500/25 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Link chapter berhasil disalin!
    </div>

    {{-- TOP HEADER BAR --}}
    <header x-show="showBars"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-y-full opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="-translate-y-full opacity-0"
            class="fixed top-0 inset-x-0 z-50 bg-[#080d1a]/95 backdrop-blur-md border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-3">

            {{-- Kiri: Tombol Back + Thumbnail Cover + Judul & Chapter --}}
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                   class="w-10 h-10 rounded-xl bg-[#0e1629] hover:bg-slate-800 border border-slate-800/90 flex items-center justify-center text-sky-400 transition shrink-0"
                   title="Kembali ke Detail Komik">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>

                {{-- Thumbnail Cover Manhwa --}}
                <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                   class="w-10 h-10 rounded-xl overflow-hidden bg-slate-900 border border-slate-700/80 hover:border-sky-500/60 transition shrink-0">
                    @if($manhwa->cover_image)
                        <img src="{{ $manhwa->cover_image }}"
                             alt="{{ $manhwa->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-[10px] font-bold text-sky-400">
                            MR
                        </div>
                    @endif
                </a>

                {{-- Judul Manhwa & Nomor Chapter --}}
                <div class="min-w-0">
                    <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                       class="block text-xs text-slate-400 hover:text-sky-400 transition truncate">
                        {{ $manhwa->title }}
                    </a>
                    <h1 class="text-sm sm:text-base font-bold text-white leading-tight truncate">
                        Chapter {{ $cleanCh }}
                    </h1>
                </div>
            </div>

            {{-- Kanan: Bookmark, Bagikan, Lapor, Pengaturan --}}
            <div class="flex items-center gap-2 shrink-0 relative">
                {{-- Bookmark --}}
                <button type="button"
                        @click="toggleBookmark()"
                        :class="bookmarked ? 'bg-sky-500/15 border-sky-500/40 text-sky-300' : 'bg-[#0e1629] border-slate-800/90 text-slate-200 hover:bg-slate-800'"
                        class="h-10 px-3 sm:px-3.5 rounded-xl border text-xs sm:text-sm font-medium flex items-center gap-2 transition">
                    <svg class="w-4 h-4 text-sky-400" :fill="bookmarked ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span class="hidden md:inline" x-text="bookmarked ? 'Tersimpan' : 'Bookmark'"></span>
                </button>

                {{-- Bagikan --}}
                <button type="button"
                        @click="shareChapter()"
                        class="h-10 px-3 sm:px-3.5 rounded-xl bg-[#0e1629] hover:bg-slate-800 border border-slate-800/90 text-slate-200 text-xs sm:text-sm font-medium flex items-center gap-2 transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span class="hidden md:inline">Bagikan</span>
                </button>

                {{-- Lapor (Flag) --}}
                <button type="button"
                        @click="reportOpen = !reportOpen; settingsOpen = false"
                        class="w-10 h-10 rounded-xl bg-[#0e1629] hover:bg-slate-800 border border-slate-800/90 flex items-center justify-center text-sky-400 transition"
                        title="Laporkan Masalah Chapter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                    </svg>
                </button>

                {{-- Settings / Sliders --}}
                <button type="button"
                        @click="settingsOpen = !settingsOpen; reportOpen = false"
                        :class="settingsOpen ? 'bg-sky-500/20 border-sky-500/50' : 'bg-[#0e1629] border-slate-800/90 hover:bg-slate-800'"
                        class="w-10 h-10 rounded-xl border flex items-center justify-center text-sky-400 transition"
                        title="Pengaturan Tampilan Baca">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </button>

                {{-- Popover Pengaturan Reader --}}
                <div x-show="settingsOpen"
                     @click.outside="settingsOpen = false"
                     x-transition
                     style="display: none;"
                     class="absolute right-0 top-12 w-72 p-4 rounded-2xl bg-[#0b1121] border border-slate-800 shadow-2xl space-y-4 z-50">
                    <div>
                        <p class="text-xs font-semibold text-slate-300 mb-2">Lebar Kanvas Baca</p>
                        <div class="grid grid-cols-3 gap-1.5 bg-[#060913] p-1 rounded-xl border border-slate-800 text-xs">
                            <button type="button"
                                    @click="readerWidth = 'max-w-2xl'"
                                    :class="readerWidth === 'max-w-2xl' ? 'bg-sky-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white'"
                                    class="py-1.5 rounded-lg transition">
                                Sempit
                            </button>
                            <button type="button"
                                    @click="readerWidth = 'max-w-3xl'"
                                    :class="readerWidth === 'max-w-3xl' ? 'bg-sky-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white'"
                                    class="py-1.5 rounded-lg transition">
                                Normal
                            </button>
                            <button type="button"
                                    @click="readerWidth = 'max-w-5xl'"
                                    :class="readerWidth === 'max-w-5xl' ? 'bg-sky-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white'"
                                    class="py-1.5 rounded-lg transition">
                                Lebar
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-300">Kecepatan Auto-Scroll</span>
                            <span class="text-sky-400 font-semibold" x-text="scrollSpeed + 'x'"></span>
                        </div>
                        <input type="range" min="1" max="6" x-model="scrollSpeed"
                               class="w-full accent-sky-500 cursor-pointer">
                    </div>
                </div>

                {{-- Popover Lapor --}}
                <div x-show="reportOpen"
                     @click.outside="reportOpen = false"
                     x-transition
                     style="display: none;"
                     class="absolute right-12 top-12 w-64 p-4 rounded-2xl bg-[#0b1121] border border-slate-800 shadow-2xl space-y-3 z-50">
                    <p class="text-xs font-bold text-white">Laporkan Chapter {{ $cleanCh }}</p>
                    <p class="text-[11px] text-slate-400 leading-relaxed">Gambar rusak, halaman tertukar, atau chapter salah?</p>
                    <button type="button"
                            @click="reportOpen = false; alert('Terima kasih! Laporan untuk Chapter {{ $cleanCh }} telah dicatat.')"
                            class="w-full py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-xs transition">
                        Kirim Laporan
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- MAIN VERTICAL COMIC CANVAS --}}
    <main class="pt-16 pb-28 min-h-screen flex flex-col items-center">
        <div :class="readerWidth"
             @click="showBars = !showBars; chapterMenuOpen = false; settingsOpen = false"
             class="w-full mx-auto transition-all duration-200 cursor-pointer select-none">
            @forelse ($chapter->pages as $page)
                <img src="{{ $page->image_path }}"
                     alt="Halaman {{ $page->page_number }}"
                     loading="lazy"
                     class="block w-full h-auto m-0 p-0 bg-slate-950">
            @empty
                <div class="py-24 text-center text-slate-400 text-sm">
                    Gambar untuk chapter ini belum tersedia.
                </div>
            @endforelse
        </div>

        {{-- Section Komentar di Bawah Gambar --}}
        <section id="comments-section" class="w-full max-w-3xl mx-auto px-4 mt-12">
            <div class="p-5 sm:p-6 rounded-2xl bg-[#0b1121] border border-slate-800/80 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-white">Diskusi Chapter {{ $cleanCh }}</h2>
                    <span class="text-xs text-slate-400">{{ $manhwa->title }}</span>
                </div>
                <div class="p-4 rounded-xl bg-[#060913] border border-slate-800/80 text-center text-xs text-slate-400">
                    Fitur komentar pembaca akan segera aktif. Gunakan tombol <span class="text-sky-400 font-medium">Selanjutnya</span> di bawah untuk lanjut membaca!
                </div>
            </div>
        </section>
    </main>

    {{-- BOTTOM FLOATING DOCK & RIGHT QUICK ACTIONS --}}
    <div x-show="showBars"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="translate-y-full opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="translate-y-full opacity-0"
         class="fixed bottom-4 inset-x-0 z-50 pointer-events-none px-3 sm:px-6">

        <div class="max-w-7xl mx-auto relative flex items-end justify-center">

            {{-- Center Floating Control Dock --}}
            <div class="pointer-events-auto relative bg-[#080d1a]/95 backdrop-blur-md border border-slate-800/90 rounded-2xl p-1.5 shadow-2xl shadow-black/60 flex items-center gap-1.5 flex-wrap justify-center">

                {{-- Dropdown Popup Pilih Chapter --}}
                <div x-show="chapterMenuOpen"
                     @click.outside="chapterMenuOpen = false"
                     x-transition
                     style="display: none;"
                     class="absolute bottom-16 left-1/2 -translate-x-1/2 w-72 sm:w-80 bg-[#0b1121] border border-slate-800 rounded-2xl shadow-2xl p-3 z-50">
                    <div class="mb-2">
                        <input type="text"
                               x-model="chapterSearch"
                               placeholder="Cari chapter..."
                               class="w-full px-3 py-2 rounded-xl bg-[#060913] border border-slate-800 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500">
                    </div>
                    <div class="max-h-60 overflow-y-auto custom-scroll space-y-1 pr-1">
                        @foreach ($allChapters as $chItem)
                            @php $itemNum = $formatNum($chItem->chapter_number); @endphp
                            <a href="{{ route('manhwa.read', [$manhwa->slug, $chItem->chapter_number]) }}"
                               x-show="chapterSearch === '' || '{{ strtolower($itemNum . ' ' . ($chItem->title ?? '')) }}'.includes(chapterSearch.toLowerCase())"
                               class="flex items-center justify-between px-3 py-2 rounded-xl text-xs transition
                                      {{ $chItem->id === $chapter->id
                                          ? 'bg-sky-500 text-slate-950 font-bold'
                                          : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <span>Chapter {{ $itemNum }}</span>
                                @if($chItem->id === $chapter->id)
                                    <span class="text-[10px] uppercase tracking-wider">Aktif</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- 1. Sebelumnya --}}
                @if ($prevChapter)
                    <a href="{{ route('manhwa.read', [$manhwa->slug, $prevChapter->chapter_number]) }}"
                       class="h-10 px-3.5 rounded-xl bg-[#0e1629] hover:bg-slate-800 text-slate-200 text-xs sm:text-sm font-medium flex items-center gap-1.5 transition">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </a>
                @else
                    <span class="h-10 px-3.5 rounded-xl bg-[#0e1629]/50 text-slate-600 text-xs sm:text-sm font-medium flex items-center gap-1.5 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </span>
                @endif

                {{-- 2. Selector Chapter Dropdown --}}
                <button type="button"
                        @click="chapterMenuOpen = !chapterMenuOpen"
                        class="h-10 px-3.5 rounded-xl bg-[#0e1629] hover:bg-slate-800 text-white text-xs sm:text-sm font-medium flex items-center gap-2 transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Chapter {{ $cleanCh }}</span>
                    <svg class="w-3.5 h-3.5 text-sky-400 transition-transform" :class="chapterMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </button>

                {{-- 3. Auto-scroll --}}
                <button type="button"
                        @click="toggleAutoScroll()"
                        :class="autoScrolling ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-[#0e1629] hover:bg-slate-800 text-slate-200'"
                        class="hidden sm:flex h-10 px-3.5 rounded-xl text-xs sm:text-sm font-medium items-center gap-2 transition">
                    <svg x-show="!autoScrolling" class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    </svg>
                    <svg x-show="autoScrolling" style="display: none;" class="w-4 h-4 text-sky-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6"/>
                    </svg>
                    <span x-text="autoScrolling ? 'Berhenti' : 'Auto-scroll'"></span>
                </button>

                {{-- 4. Komentar --}}
                <button type="button"
                        @click="scrollToComments()"
                        class="hidden md:flex h-10 px-3.5 rounded-xl bg-[#0e1629] hover:bg-slate-800 text-slate-200 text-xs sm:text-sm font-medium items-center gap-2 transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>Komentar</span>
                </button>

                {{-- 5. Selanjutnya (Primary Sky-Blue CTA) --}}
                @if ($nextChapter)
                    <a href="{{ route('manhwa.read', [$manhwa->slug, $nextChapter->chapter_number]) }}"
                       class="h-10 px-4 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 text-xs sm:text-sm font-bold flex items-center gap-1.5 shadow-lg shadow-sky-500/20 transition">
                        <span>Selanjutnya</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                       class="h-10 px-4 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 text-xs sm:text-sm font-bold flex items-center gap-1.5 shadow-lg shadow-sky-500/20 transition">
                        <span>Selesai</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </a>
                @endif
            </div>

            {{-- Right Floating Circular Quick Buttons (Home & Scroll Jump) --}}
            <div class="hidden lg:flex flex-col gap-2.5 pointer-events-auto absolute right-0 bottom-0">
                <a href="{{ route('manhwa.index') }}"
                   class="w-11 h-11 rounded-full bg-[#080d1a]/95 hover:bg-slate-800 border border-slate-800/90 flex items-center justify-center text-slate-200 hover:text-sky-400 shadow-xl transition"
                   title="Kembali ke Katalog">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </a>

                <button type="button"
                        @click="jumpScroll()"
                        class="w-11 h-11 rounded-full bg-[#080d1a]/95 hover:bg-slate-800 border border-slate-800/90 flex items-center justify-center text-sky-400 shadow-xl transition"
                        :title="atBottom ? 'Kembali ke Atas' : 'Lompat ke Bawah'">
                    <svg class="w-5 h-5 transition-transform duration-200" :class="atBottom ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

</body>
</html>