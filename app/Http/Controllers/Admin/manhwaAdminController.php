<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Services\ShinigamiScraperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class ManhwaAdminController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['title']);

        Manhwa::create([
            'title' => $validated['title'],
            'slug' => $slug,
        ]);

        return back()->with('status', 'Manhwa "' . $validated['title'] . '" berhasil ditambahkan.');
    }

    public function destroy(Manhwa $manhwa)
    {
        $title = $manhwa->title;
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

        Artisan::call('scrape:shinigami', [
            'slug' => $manhwa->slug,
        ]);

        return back()->with('status', 'Proses scrape untuk "' . $manhwa->title . '" selesai dijalankan.');
    }
}