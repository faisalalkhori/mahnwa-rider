<?php

namespace App\Services;

use App\Models\Chapters;
use App\Models\Chapter_pages;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class ShinigamiScraperService
{
    private string $baseApiUrl = 'https://api.shinigami.io/v1';

    private function client(): PendingRequest
    {
        return Http::withoutVerifying()
            ->timeout(25)
            ->retry(2, 500)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36',
                'Accept' => 'application/json, text/plain, */*',
                'Origin' => 'https://s1.shinigami.mx',
                'Referer' => 'https://s1.shinigami.mx/',
            ]);
    }

    public function fetchChapterList(string $mangaId, int $limit = 2000): array
    {
        $response = $this->client()->get("{$this->baseApiUrl}/chapter/{$mangaId}/list", [
            'limit' => $limit,
            'sort_by' => 'chapter_number',
            'sort_order' => 'desc',
        ]);

        if (! $response->successful()) {
            throw new RuntimeException("Gagal mengambil daftar chapter. HTTP {$response->status()}");
        }

        $json = $response->json();

        if (! is_array($json)) {
            return [];
        }

        $data = data_get($json, 'data');

        if (is_array($data)) {
            if (array_is_list($data)) {
                return $data;
            }

            foreach (['data', 'items', 'chapters'] as $key) {
                if (isset($data[$key]) && is_array($data[$key])) {
                    return $data[$key];
                }
            }
        }

        return [];
    }

    public function fetchChapterDetail(string $chapterId): array
    {
        $response = $this->client()->get("{$this->baseApiUrl}/chapter/detail/{$chapterId}");

        if (! $response->successful()) {
            throw new RuntimeException("Gagal mengambil detail chapter {$chapterId}. HTTP {$response->status()}");
        }

        $data = data_get($response->json(), 'data');

        if (! is_array($data) || empty($data['chapter_id'])) {
            throw new RuntimeException("Struktur data detail chapter tidak valid untuk {$chapterId}");
        }

        return $data;
    }

    public function syncChapter(string $chapterId, ?string $localManhwaId = null): Chapters
    {
        $data = $this->fetchChapterDetail($chapterId);

        $chapterNumber = (float) ($data['chapter_number'] ?? 0);
        $rawTitle = trim((string) ($data['chapter_title'] ?? ''));
        $title = $rawTitle !== '' ? $rawTitle : "Chapter {$chapterNumber}";
        $slug = Str::slug("chapter-{$chapterNumber}-" . substr($data['chapter_id'], 0, 8));

        $releasedAt = ! empty($data['release_date'])
            ? Carbon::parse($data['release_date'])
            : null;

        $chapter = Chapters::updateOrCreate(
            ['chapter_id' => $data['chapter_id']],
            [
                'manhwa_id' => $localManhwaId ?? ($data['manga_id'] ?? ''),
                'chapter_number' => $chapterNumber,
                'title' => $title,
                'slug' => $slug,
                'views' => (int) ($data['view_count'] ?? 0),
                'prev_chapter_id' => $data['prev_chapter_id'] ?? null,
                'next_chapter_id' => $data['next_chapter_id'] ?? null,
                'released_at' => $releasedAt,
            ]
        );

        $baseUrl = rtrim((string) ($data['base_url'] ?? 'https://cdn.shinigami.gg'), '/');
        $path = trim((string) data_get($data, 'chapter.path', ''), '/');
        $files = data_get($data, 'chapter.data', []);
        $dims = data_get($data, 'chapter.dims', []);

        foreach ($files as $index => $filename) {
            $pageNumber = $index + 1;
            $cleanFile = ltrim((string) $filename, '/');
            $imageUrl = $baseUrl . '/' . $path . '/' . $cleanFile;

            $width = isset($dims[$index][0]) ? (int) $dims[$index][0] : null;
            $height = isset($dims[$index][1]) ? (int) $dims[$index][1] : null;

            Chapter_pages::updateOrCreate(
                [
                    'chapter_id' => $chapter->chapter_id,
                    'page_number' => $pageNumber,
                ],
                [
                    'image_path' => $imageUrl,
                    'image_url' => $imageUrl,
                    'width' => $width,
                    'height' => $height,
                ]
            );
        }

        return $chapter->load('pages');
    }

    public function syncMangaChapters(string $mangaId, ?int $maxChapters = null, ?string $localManhwaId = null): int
    {
        $items = $this->fetchChapterList($mangaId);
        $synced = 0;

        foreach ($items as $item) {
            if ($maxChapters !== null && $synced >= $maxChapters) {
                break;
            }

            $chapterId = $item['chapter_id'] ?? null;
            if (! $chapterId) {
                continue;
            }

            $this->syncChapter($chapterId, $localManhwaId);
            $synced++;
        }

        return $synced;
    }

    /**
     * @param  array<int, string>  $chapterIds
     * @return array{synced: int, failed: array<int, array{chapter_id: string, error: string}>}
     */
    public function syncChapterIds(array $chapterIds, ?string $localManhwaId = null): array
    {
        $synced = 0;
        $failed = [];

        foreach ($chapterIds as $rawId) {
            $chapterId = trim((string) $rawId);
            if ($chapterId === '') {
                continue;
            }

            try {
                $this->syncChapter($chapterId, $localManhwaId);
                $synced++;
            } catch (\Throwable $e) {
                $failed[] = [
                    'chapter_id' => $chapterId,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'synced' => $synced,
            'failed' => $failed,
        ];
    }

    /**
     * @param  'prev'|'next'  $direction
     * @return array{synced: int, last_chapter_id: ?string, failed: array<int, array{chapter_id: string, error: string}>}
     */
    public function syncChapterChain(
        string $startChapterId,
        string $direction = 'prev',
        int $maxChapters = 10,
        ?string $localManhwaId = null,
        bool $includeStart = true
    ): array {
        $direction = $direction === 'next' ? 'next' : 'prev';
        $nextKey = $direction === 'next' ? 'next_chapter_id' : 'prev_chapter_id';

        $currentId = trim($startChapterId);
        $visited = [];
        $synced = 0;
        $failed = [];
        $firstIteration = true;

        while ($currentId !== '' && $synced < $maxChapters && ! in_array($currentId, $visited, true)) {
            $visited[] = $currentId;

            try {
                $chapter = $this->syncChapter($currentId, $localManhwaId);

                if (! ($firstIteration && ! $includeStart)) {
                    $synced++;
                }

                $currentId = (string) ($chapter->{$nextKey} ?? '');
            } catch (\Throwable $e) {
                $failed[] = [
                    'chapter_id' => $currentId,
                    'error' => $e->getMessage(),
                ];
                break;
            }

            $firstIteration = false;
        }

        return [
            'synced' => $synced,
            'last_chapter_id' => $currentId !== '' ? $currentId : null,
            'failed' => $failed,
        ];
    }
}