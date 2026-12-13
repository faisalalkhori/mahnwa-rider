<?php

namespace App\Console\Commands;

use App\Services\ShinigamiScraperService;
use Illuminate\Console\Command;
use Throwable;

class ScrapeShinigamiCommand extends Command
{
    protected $signature = 'scrape:shinigami
        {--manga= : ID manga di Shinigami (contoh: 5c612573-fe38-42df-8618-dc3de1c9d04a)}
        {--chapter= : ID chapter spesifik di Shinigami (opsional, untuk sync 1 chapter)}
        {--manhwa-id= : ID manhwa di database lokal (contoh: 4)}
        {--limit= : Batas jumlah chapter saat sync daftar manga (opsional)}
        {--delay=300 : Jeda antar request dalam milidetik (default: 300ms)}';

    protected $description = 'Ambil dan sinkronkan data chapter beserta halaman panel dari API Shinigami';

    public function handle(ShinigamiScraperService $scraper): int
    {
        $mangaId = $this->option('manga');
        $chapterId = $this->option('chapter');
        $localManhwaId = $this->option('manhwa-id');
        $limitOption = $this->option('limit');
        $maxChapters = $limitOption !== null ? max(1, (int) $limitOption) : null;
        $delayMs = max(0, (int) $this->option('delay'));

        if (! $chapterId && ! $mangaId) {
            $this->error('Harap isi minimal salah satu opsi: --chapter=... atau --manga=...');
            return self::FAILURE;
        }

        try {
            if ($chapterId) {
                $this->info("Menyinkronkan chapter: {$chapterId}...");
                $chapter = $scraper->syncChapter((string) $chapterId, $localManhwaId);
                $this->info("Selesai -> ID: {$chapter->id} | ManhwaID: {$chapter->manhwa_id} | Ch: {$chapter->chapter_number} | Pages: {$chapter->pages->count()}");
                return self::SUCCESS;
            }

            $this->info("Mengambil daftar chapter untuk manga: {$mangaId}...");
            $items = $scraper->fetchChapterList((string) $mangaId);

            if (empty($items)) {
                $this->warn('Daftar chapter kosong.');
                return self::SUCCESS;
            }

            $totalTarget = $maxChapters !== null ? min($maxChapters, count($items)) : count($items);
            $this->info("Ditemukan " . count($items) . " chapter. Memproses {$totalTarget} chapter...");

            $synced = 0;
            $failed = 0;

            foreach ($items as $item) {
                if ($maxChapters !== null && $synced >= $maxChapters) {
                    break;
                }

                $targetChapterId = $item['chapter_id'] ?? null;
                if (! $targetChapterId) {
                    continue;
                }

                try {
                    $chapter = $scraper->syncChapter((string) $targetChapterId, $localManhwaId);
                    $synced++;
                    $this->line("[OK] Ch {$chapter->chapter_number} ({$chapter->pages->count()} halaman)");
                } catch (Throwable $e) {
                    $failed++;
                    $this->warn("[GAGAL] Chapter {$targetChapterId}: {$e->getMessage()}");
                }

                if ($delayMs > 0) {
                    usleep($delayMs * 1000);
                }
            }

            $this->newLine();
            $this->info("Sinkronisasi selesai. Berhasil: {$synced} | Gagal: {$failed}");
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Terjadi kesalahan: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}