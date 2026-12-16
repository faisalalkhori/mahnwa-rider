
@extends('layouts.reader')

@section('content')

<div class="min-h-screen bg-[#060913] text-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- HEADER --}}
        <div class="mb-7">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-blue-400 text-xl">▣</span>
                <span class="text-blue-400 font-semibold tracking-wide">
                    MANHWA RIDERS
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold">
                Semua Komik
            </h1>

            <p class="text-gray-400 text-sm mt-2">
                Jelajahi berbagai koleksi komik favoritmu.
            </p>
        </div>

        {{-- JUDUL KATALOG --}}
        <div class="flex justify-between items-center mb-5 pb-4 border-b border-gray-800">

            <div>
                <h2 class="text-xl font-bold">
                    Koleksi Manhwa
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Daftar komik MANHWA RIDERS
                </p>
            </div>

            <span class="bg-[#111D35] border border-blue-500/20 text-blue-400 px-4 py-2 rounded-lg text-sm font-semibold">
                {{ $manhwas->total() }} Komik
            </span>

        </div>

        {{-- GRID KOMIK: 5 KOLOM DESKTOP --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

            @forelse ($manhwas as $manhwa)

                <a href="{{ route('manhwa.show', $manhwa->slug) }}"
                   class="group flex gap-3 p-3 bg-[#111A32] border border-[#1D2A48] rounded-xl hover:border-blue-500 hover:bg-[#172442] transition duration-300 min-w-0">

                    {{-- COVER KOMIK --}}
                    <div class="w-20 flex-shrink-0 aspect-[3/4] overflow-hidden rounded-lg bg-gray-900">

                        @if ($manhwa->cover_image)

                            <img
                                src="{{ asset($manhwa->cover_image) }}"
                                alt="{{ $manhwa->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                loading="lazy">

                        @else

                            <div class="w-full h-full flex items-center justify-center text-gray-500 text-xs text-center">
                                No Cover
                            </div>

                        @endif

                    </div>

                    {{-- INFORMASI KOMIK --}}
                    <div class="flex-1 min-w-0 flex flex-col">

                        {{-- JUDUL --}}
                        <h3 class="text-xs sm:text-sm font-bold text-gray-100 leading-snug line-clamp-2 group-hover:text-blue-400 transition">
                            {{ $manhwa->title }}
                        </h3>

                        {{-- STATUS --}}
                        <div class="flex items-center justify-between gap-1 mt-2">

                            <span class="text-[10px] text-gray-400">
                                Status
                            </span>

                            @if (strtolower($manhwa->status) === 'completed')
                                <span class="bg-red-600 text-white text-[9px] px-2 py-1 rounded font-bold">
                                    Completed
                                </span>
                            @else
                                <span class="bg-emerald-600 text-white text-[9px] px-2 py-1 rounded font-bold">
                                    Ongoing
                                </span>
                            @endif

                        </div>

                        {{-- JUMLAH CHAPTER --}}
                        <div class="flex items-center justify-between gap-1 mt-2">

                            <span class="text-[10px] text-gray-400">
                                Chapter
                            </span>

                            <span class=" text-white text-[10px] px-2 py-1 rounded font-bold">
                                {{ $manhwa->chapters_count }}
                            </span>

                        </div>

                        {{-- AUTHOR --}}
                        <div class="mt-2">
                            <p class="text-[10px] text-gray-500 truncate">
                                {{ $manhwa->author ?: 'Unknown Author' }}
                            </p>
                        </div>

                        {{-- TAHUN RILIS --}}
                        <div class="mt-auto pt-2">
                            <span class="text-[10px] text-gray-500">
                                {{ $manhwa->release_year ?: 'Tahun tidak diketahui' }}
                            </span>
                        </div>

                    </div>

                </a>

            @empty

                {{-- JIKA BELUM ADA KOMIK --}}
                <div class="col-span-full text-center py-16 bg-[#111A32] rounded-xl">
                    <p class="text-gray-400">
                        Belum ada komik yang tersedia.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($manhwas->hasPages())

            <div class="mt-8 flex justify-center">
                {{ $manhwas->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
