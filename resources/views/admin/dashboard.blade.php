<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Manhwa Riders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#09090b] text-zinc-100 px-5 py-8 antialiased selection:bg-zinc-700 selection:text-white">
    <div class="max-w-5xl mx-auto space-y-8">

        {{-- Top Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-800 pb-5">
            <div>
                <p class="text-xs uppercase tracking-wider text-zinc-500">Manhwa Riders</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-white mt-0.5">Dashboard Admin</h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('manhwa.index') }}"
                    class="rounded-xl border border-zinc-800 bg-zinc-900/80 hover:bg-zinc-800 px-4 py-2 text-sm text-zinc-300 transition">
                    Lihat Katalog
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl bg-zinc-800 hover:bg-zinc-700 px-4 py-2 text-sm text-white transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Notifikasi Status / Error --}}
        @if (session('status'))
            <div class="rounded-xl bg-emerald-950/60 border border-emerald-800/70 px-4 py-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-red-950/60 border border-red-800/70 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-zinc-900/80 border border-zinc-800 p-5">
                <p class="text-sm text-zinc-400">Total Judul Manhwa</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalManhwa ?? 0 }}</p>
            </div>

            <div class="rounded-2xl bg-zinc-900/80 border border-zinc-800 p-5">
                <p class="text-sm text-zinc-400">Total Chapter Tersimpan</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalChapter ?? 0 }}</p>
            </div>
        </div>

        {{-- Grid Aksi: Jalankan Scraper & Tambah Manhwa --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Panel Scraper --}}
            <div class="rounded-2xl bg-zinc-900/80 border border-zinc-800 p-6">
                <h2 class="text-lg font-semibold text-white">Kontrol Scraper</h2>
                <p class="text-sm text-zinc-400 mt-1">
                    Jalankan sinkronisasi chapter otomatis atau manual (berantai / daftar chapter ID).
                </p>

                <form method="POST" action="{{ route('admin.scrape') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm text-zinc-400 mb-1.5">Pilih Judul Manhwa</label>
                        <select name="manhwa_id" required
                            class="w-full rounded-xl bg-zinc-950 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-4 py-2.5 text-sm text-white">
                            <option value="">-- Pilih Manhwa --</option>
                            @foreach ($manhwas ?? [] as $item)
                                <option value="{{ $item->id }}" @selected(old('manhwa_id') == $item->id)>
                                    {{ $item->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-zinc-400 mb-1.5">Mode Sinkronisasi</label>
                        <select id="scrape-mode" name="mode"
                            class="w-full rounded-xl bg-zinc-950 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-4 py-2.5 text-sm text-white">
                            <option value="auto" @selected(old('mode', 'auto') === 'auto')>Otomatis (List API / Artisan)</option>
                            <option value="chain" @selected(old('mode') === 'chain')>Berantai (prev / next dari Chapter ID awal)</option>
                            <option value="ids" @selected(old('mode') === 'ids')>Daftar Chapter ID Manual</option>
                        </select>
                    </div>

                    {{-- Input Mode Berantai --}}
                    <div id="mode-chain-fields" class="space-y-3 rounded-xl bg-zinc-950/70 border border-zinc-800/90 p-3.5 hidden">
                        <div>
                            <label class="block text-xs text-zinc-400 mb-1">Start Chapter ID</label>
                            <input type="text" name="start_chapter_id" value="{{ old('start_chapter_id') }}"
                                placeholder="Contoh: 7417091f-3cb1-4bc7-ba02-b04f58815662"
                                class="w-full rounded-lg bg-zinc-900 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-3 py-2 text-xs text-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs text-zinc-400 mb-1">Arah Rantai</label>
                                <select name="direction"
                                    class="w-full rounded-lg bg-zinc-900 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-3 py-2 text-xs text-white">
                                    <option value="prev" @selected(old('direction', 'prev') === 'prev')>Mundur (prev)</option>
                                    <option value="next" @selected(old('direction') === 'next')>Maju (next)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs text-zinc-400 mb-1">Maks. Chapter</label>
                                <input type="number" name="max_chapters" value="{{ old('max_chapters', 10) }}"
                                    min="1" max="200"
                                    class="w-full rounded-lg bg-zinc-900 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-3 py-2 text-xs text-white">
                            </div>
                        </div>
                    </div>

                    {{-- Input Mode Daftar ID Manual --}}
                    <div id="mode-ids-fields" class="space-y-2 rounded-xl bg-zinc-950/70 border border-zinc-800/90 p-3.5 hidden">
                        <label class="block text-xs text-zinc-400">Chapter ID (pisahkan enter, koma, atau spasi)</label>
                        <textarea name="chapter_ids" rows="3"
                            placeholder="7417091f-3cb1-4bc7-ba02-b04f58815662
3f3f8461-f84d-4f8b-93c7-960670e63a63"
                            class="w-full rounded-lg bg-zinc-900 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-3 py-2 text-xs text-white">{{ old('chapter_ids') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-white text-zinc-950 font-semibold py-2.5 text-sm hover:bg-zinc-200 transition cursor-pointer">
                        Jalankan Scraper
                    </button>
                </form>
            </div>

            {{-- Form Tambah Manhwa --}}
            <div class="rounded-2xl bg-zinc-900/80 border border-zinc-800 p-6">
                <h2 class="text-lg font-semibold text-white">Tambah Manhwa Baru</h2>
                <p class="text-sm text-zinc-400 mt-1">
                    Tambahkan judul manhwa baru ke database sebelum melakukan scrape.
                </p>

                <form method="POST" action="{{ route('admin.manhwa.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm text-zinc-400 mb-1.5">Judul Manhwa</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            placeholder="Contoh: Omniscient Reader's Viewpoint"
                            class="w-full rounded-xl bg-zinc-950 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-4 py-2.5 text-sm text-white">
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                        Simpan Manhwa
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Manhwa di Database --}}
        <div class="rounded-2xl bg-zinc-900/80 border border-zinc-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800">
                <h2 class="text-lg font-semibold text-white">Daftar Manhwa</h2>
            </div>

            @if (empty($manhwas) || $manhwas->isEmpty())
                <div class="p-6 text-sm text-zinc-400">Belum ada data manhwa.</div>
            @else
                <div class="divide-y divide-zinc-800">
                    @foreach ($manhwas as $manhwa)
                        <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="font-medium text-white">{{ $manhwa->title }}</p>
                                <p class="text-xs text-zinc-400 mt-0.5">
                                    Slug: <span class="text-zinc-300">{{ $manhwa->slug }}</span> •
                                    {{ $manhwa->chapters_count ?? 0 }} Chapter
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('manhwa.show', ['slug' => $manhwa->slug]) }}"
                                    class="rounded-lg border border-zinc-700 px-3 py-1.5 text-xs text-zinc-200 hover:bg-zinc-800 transition">
                                    Buka Detail
                                </a>

                                <form method="POST" action="{{ route('admin.manhwa.destroy', $manhwa->id) }}"
                                    onsubmit="return confirm('Hapus manhwa ini beserta data terkait?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg bg-red-950/70 border border-red-800/70 px-3 py-1.5 text-xs text-red-300 hover:bg-red-900/70 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <script>
        (function () {
            const modeSelect = document.getElementById('scrape-mode');
            const chainFields = document.getElementById('mode-chain-fields');
            const idsFields = document.getElementById('mode-ids-fields');

            if (!modeSelect || !chainFields || !idsFields) return;

            function toggleModeFields() {
                const mode = modeSelect.value;
                chainFields.classList.toggle('hidden', mode !== 'chain');
                idsFields.classList.toggle('hidden', mode !== 'ids');
            }

            modeSelect.addEventListener('change', toggleModeFields);
            toggleModeFields();
        })();
    </script>
</body>

</html>