<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Services\ShinigamiScraperService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ManhwaAdminController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'cover_url' => ['nullable', 'url', 'max:500'],
        ]);

        // Pastikan slug selalu valid dan unik
        $baseSlug = Str::slug($validated['title']);
        if ($baseSlug === '') {
            $baseSlug = 'manhwa-' . Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        $counter = 2;
        while (Manhwa::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $coverImage = null;
        if ($request->hasFile('cover_file')) {
            $coverImage = $this->saveCoverFile($request->file('cover_file'), $slug);
        } elseif (! empty($validated['cover_url'])) {
            $coverImage = trim($validated['cover_url']);
        }

        Manhwa::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'cover_image' => $coverImage,
        ]);

        return back()->with('status', 'Manhwa "' . $validated['title'] . '" berhasil ditambahkan.');
    }

    public function updateCover(Request $request, Manhwa $manhwa)
    {
        $validated = $request->validate([
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'cover_url' => ['nullable', 'url', 'max:500'],
        ]);

        if ($request->hasFile('cover_file')) {
            $this->deleteLocalCover($manhwa->cover_image);

            $coverPath = $this->saveCoverFile($request->file('cover_file'), $manhwa->slug);
            $manhwa->update(['cover_image' => $coverPath]);

            return back()->with('status', 'Cover untuk "' . $manhwa->title . '" berhasil diperbarui.');
        }

        if (! empty($validated['cover_url'])) {
            $this->deleteLocalCover($manhwa->cover_image);

            $manhwa->update(['cover_image' => trim($validated['cover_url'])]);

            return back()->with('status', 'URL cover untuk "' . $manhwa->title . '" berhasil diperbarui.');
        }

        return back()->withErrors(['cover_file' => 'Pilih file gambar atau masukkan URL cover terlebih dahulu.']);
    }

    public function destroy(Manhwa $manhwa)
    {
        $title = $manhwa->title;
        $this->deleteLocalCover($manhwa->cover_image);
        $manhwa->delete();

        return back()->with('status', 'Manhwa "' . $title . '" berhasil dihapus.');
    }

    public function scrape(Request $request, ShinigamiScraperService $scraper)
    {
        $validated = $request->validate([
            'manhwa_id' => ['required', 'exists:manhwas,id'],
            'mode' => ['nullable', 'in:auto,chain,ids'],
            'start_chapter_id' => ['nullable', 'string'],
            'direction' => ['nullable', 'in:prev,next'],
            'max_chapters' => ['nullable', 'integer', 'min:1', 'max:200'],
            'chapter_ids' => ['nullable', 'string'],
        ]);

        $manhwa = Manhwa::findOrFail($validated['manhwa_id']);
        $mode = $validated['mode'] ?? 'auto';
        $localManhwaId = (string) $manhwa->id;

        if ($mode === 'chain') {
            $startId = trim((string) ($validated['start_chapter_id'] ?? ''));
            if ($startId === '') {
                return back()->withErrors(['start_chapter_id' => 'Masukkan Chapter ID awal untuk mode berantai.']);
            }

            $result = $scraper->syncChapterChain(
                startChapterId: $startId,
                direction: $validated['direction'] ?? 'prev',
                maxChapters: (int) ($validated['max_chapters'] ?? 10),
                localManhwaId: $localManhwaId,
                includeStart: true
            );

            return back()->with(
                'status',
                "Scrape berantai untuk \"{$manhwa->title}\" selesai: {$result['synced']} chapter masuk, gagal " . count($result['failed']) . '.'
            );
        }

        if ($mode === 'ids') {
            $ids = preg_split('/[\s,]+/', (string) ($validated['chapter_ids'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
            $result = $scraper->syncChapterIds($ids, $localManhwaId);

            return back()->with(
                'status',
                "Scrape manual ID untuk \"{$manhwa->title}\" selesai: {$result['synced']} chapter masuk, gagal " . count($result['failed']) . '.'
            );
        }

        $params = array_filter([
            'slug' => $manhwa->slug,
            '--manhwa-id' => $localManhwaId,
            '--manga' => config("shinigami.manga_map.{$manhwa->slug}") ?: null,
        ]);

        $exitCode = Artisan::call('scrape:shinigami', $params);
        $output = trim(Artisan::output());

        if ($exitCode !== 0) {
            return back()->withErrors([
                'scrape' => $output !== ''
                    ? "Scrape otomatis untuk \"{$manhwa->title}\" gagal: {$output}"
                    : "Scrape otomatis untuk \"{$manhwa->title}\" gagal dijalankan.",
            ]);
        }

        return back()->with(
            'status',
            $output !== ''
                ? "Proses scrape otomatis untuk \"{$manhwa->title}\" selesai: {$output}"
                : 'Proses scrape otomatis untuk "' . $manhwa->title . '" selesai dijalankan.'
        );
    }

    private function saveCoverFile(UploadedFile $file, string $slug): string
    {
        $destination = public_path('images/covers');
        if (! File::isDirectory($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        return 'images/covers/' . $filename;
    }

    private function deleteLocalCover(?string $coverPath): void
    {
        if (! $coverPath || preg_match('#^https?://#i', $coverPath)) {
            return;
        }

        $fullPath = public_path(ltrim($coverPath, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}