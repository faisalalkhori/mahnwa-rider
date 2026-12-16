<?php

namespace App\Services;

use App\Models\Chapters;
use App\Models\Chapter_pages;
use App\Models\Manhwa;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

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

    public function fetchMangaDetail(string $mangaId): array
    {
        foreach (["{$this->baseApiUrl}/manga/detail/{$mangaId}", "{$this->baseApiUrl}/manga/{$mangaId}"] as $url) {
            $response = $this->client()->get($url);

            if (! $response->successful()) {
                continue;
            }

            $json = $response->json();
            $data = is_array(data_get($json, 'data')) && ! array_is_list(data_get($json, 'data'))
                ? data_get($json, 'data')
                : $json;

            if (is_array($data) && ! empty($data)) {
                return $data;
            }
        }

        throw new RuntimeException("Gagal mengambil detail manhwa {$mangaId}");
    }

    public function syncMangaMeta(string $mangaId, ?string $localManhwaId = null): ?object
    {
        if (! class_exists(Manhwa::class)) {
            return null;
        }

        $data = $this->fetchMangaDetail($mangaId);

        // 1. Author dari taxonomy.Author atau field author/authors
        $authorItems = data_get($data, 'taxonomy.Author')
            ?? data_get($data, 'author')
            ?? data_get($data, 'authors')
            ?? [];

        $authorNames = [];
        if (is_array($authorItems)) {
            foreach ($authorItems as $item) {
                $name = trim((string) (is_array($item) ? ($item['name'] ?? $item['title'] ?? '') : $item));
                if ($name !== '' && ! in_array($name, $authorNames, true)) {
                    $authorNames[] = $name;
                }
            }
        } elseif (is_string($authorItems) && trim($authorItems) !== '') {
            $authorNames[] = trim($authorItems);
        }

        $author = mb_substr(strip_tags(implode(', ', $authorNames)), 0, 255);

        // 2. Synopsis dari description / synopsis / summary
        $rawSynopsis = data_get($data, 'description')
            ?? data_get($data, 'synopsis')
            ?? data_get($data, 'summary')
            ?? '';
        $synopsis = trim(strip_tags((string) $rawSynopsis));

        // 3. Release Year ("2020" / tanggal -> 2020)
        $rawYear = (string) (
            data_get($data, 'release_year')
            ?? data_get($data, 'year')
            ?? data_get($data, 'published_year')
            ?? data_get($data, 'release_date')
            ?? ''
        );
        $year = preg_match('/\b(19|20)\d{2}\b/', $rawYear, $matches)
            ? (int) $matches[0]
            : null;

        // 4. Title, Alternative Title, dan Cover
        $title = trim((string) (data_get($data, 'title') ?? data_get($data, 'name') ?? ''));

        $rawAltTitle = data_get($data, 'alternative_title')
            ?? data_get($data, 'alt_title')
            ?? data_get($data, 'alternative_titles')
            ?? data_get($data, 'other_title')
            ?? '';

        if (is_array($rawAltTitle)) {
            $altParts = [];
            foreach ($rawAltTitle as $altItem) {
                $val = trim((string) (is_array($altItem) ? ($altItem['title'] ?? $altItem['name'] ?? '') : $altItem));
                if ($val !== '' && ! in_array($val, $altParts, true)) {
                    $altParts[] = $val;
                }
            }
            $rawAltTitle = implode(', ', $altParts);
        }

        $altTitle = mb_substr(trim(strip_tags((string) $rawAltTitle)), 0, 255);
        $coverUrl = trim((string) (data_get($data, 'cover_portrait_url') ?: data_get($data, 'cover_image_url') ?: ''));

        $manhwa = null;

        if ($localManhwaId !== null && $localManhwaId !== '') {
            $manhwa = Manhwa::query()->find($localManhwaId);
        }

        if (! $manhwa && $title !== '') {
            $normalizedTitle = str_replace(["’", "‘", "'"], '', $title);
            $slugCandidates = array_values(array_unique(array_filter([
                Str::slug($title),
                Str::slug($normalizedTitle),
                Str::slug(str_replace(["’", "‘", "'"], ' ', $title)),
            ])));

            $manhwa = Manhwa::query()
                ->whereIn('slug', $slugCandidates)
                ->orWhereRaw('LOWER(title) = ?', [mb_strtolower($title)])
                ->orWhereRaw('LOWER(title) = ?', [mb_strtolower($normalizedTitle)])
                ->first();
        }

        if (! $manhwa) {
            Log::warning('Manhwa lokal tidak ditemukan saat syncMangaMeta', [
                'manga_id' => $mangaId,
                'local_manhwa_id' => $localManhwaId,
                'api_title' => $title,
            ]);
            return null;
        }

        $table = $manhwa->getTable();
        $updates = [];

        if ($author !== '' && Schema::hasColumn($table, 'author')) {
            $updates['author'] = $author;
        }

        if ($synopsis !== '') {
            if (Schema::hasColumn($table, 'synopsis')) {
                $updates['synopsis'] = $synopsis;
            } elseif (Schema::hasColumn($table, 'description')) {
                $updates['description'] = $synopsis;
            }
        }

        if ($year !== null && Schema::hasColumn($table, 'release_year')) {
            $updates['release_year'] = $year;
        }

        if ($altTitle !== '' && Schema::hasColumn($table, 'alternative_title')) {
            $updates['alternative_title'] = $altTitle;
        }

        if ($coverUrl !== '' && Schema::hasColumn($table, 'cover_image') && empty($manhwa->cover_image)) {
            $updates['cover_image'] = mb_substr($coverUrl, 0, 255);
        }

        if (! empty($updates)) {
            $manhwa->update($updates);
        }

        return $manhwa->fresh();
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

        $mangaIdFromChapter = trim((string) (
            data_get($data, 'manga_id')
            ?? data_get($data, 'manga.manga_id')
            ?? data_get($data, 'manga.id')
            ?? data_get($data, 'series_id')
            ?? data_get($data, 'comic_id')
            ?? ''
        ));

        $chapter = Chapters::updateOrCreate(
            ['chapter_id' => $data['chapter_id']],
            [
                'manhwa_id' => $localManhwaId ?? $mangaIdFromChapter,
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

        // Sinkronkan metadata manhwa otomatis saat chapter diproses (terutama untuk mode chain / manual IDs)
        if ($mangaIdFromChapter !== '') {
            try {
                $this->syncMangaMeta($mangaIdFromChapter, $localManhwaId);
            } catch (Throwable $e) {
                Log::warning('Gagal syncMangaMeta saat syncChapter', [
                    'chapter_id' => $chapterId,
                    'manga_id' => $mangaIdFromChapter,
                    'manhwa_id' => $localManhwaId,
                    'error' => $e->getMessage(),
                ]);
            }
        } else {
            Log::warning('manga_id tidak ditemukan pada detail chapter', [
                'chapter_id' => $chapterId,
                'keys' => array_keys($data),
            ]);
        }

        return $chapter->load('pages');
    }

    public function syncMangaChapters(string $mangaId, ?int $maxChapters = null, ?string $localManhwaId = null): int
    {
        try {
            $this->syncMangaMeta($mangaId, $localManhwaId);
        } catch (Throwable $e) {
            Log::warning('Gagal syncMangaMeta saat syncMangaChapters', [
                'manga_id' => $mangaId,
                'manhwa_id' => $localManhwaId,
                'error' => $e->getMessage(),
            ]);
        }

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

            $this->syncChapter((string) $chapterId, $localManhwaId);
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
            } catch (Throwable $e) {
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
            } catch (Throwable $e) {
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