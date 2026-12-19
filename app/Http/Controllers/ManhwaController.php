<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Chapters;
use App\Models\Manhwa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManhwaController extends Controller
{
    // Halaman Index Manhwa
    public function index(Request $request): View
    {
        $query = Manhwa::query()->withCount('chapters');

        if ($request->filled('q')) {
            $search = $request->string('q');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('alternative_title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $manhwas = $query->latest()->paginate(12)->withQueryString();

        return view('manhwa.index', compact('manhwas'));
    }

    // Halaman Komik
    public function komik(): View
    {
        $manhwas = Manhwa::query()
            ->withCount('chapters')
            ->latest()
            ->paginate(24);

        return view('manhwa.komik', compact('manhwas'));
    }

    // Halaman Detail Manhwa
    public function show(string $slug): View
    {
        $manhwa = Manhwa::where('slug', $slug)
            ->with(['chapters' => function ($query) {
                $query->orderBy('chapter_number', 'desc');
            }])
            ->firstOrFail();

        $manhwa->increment('views');

        $isBookmarked = Auth::check() && Bookmark::where('user_id', Auth::id())
            ->where('manhwa_id', $manhwa->id)
            ->exists();

        return view('manhwa.show', compact('manhwa', 'isBookmarked'));
    }

    // Halaman Reader
    public function read(string $slug, string $chapterNumber): View
    {
        $manhwa = Manhwa::where('slug', $slug)->firstOrFail();

        $chapter = Chapters::where('manhwa_id', $manhwa->id)
            ->where('chapter_number', $chapterNumber)
            ->with('pages')
            ->firstOrFail();

        $chapter->increment('views');

        $prevChapter = Chapters::where('manhwa_id', $manhwa->id)
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();

        $nextChapter = Chapters::where('manhwa_id', $manhwa->id)
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number', 'asc')
            ->first();

        $isBookmarked = Auth::check() && Bookmark::where('user_id', Auth::id())
            ->where('manhwa_id', $manhwa->id)
            ->exists();

        return view('manhwa.read', compact(
            'manhwa',
            'chapter',
            'prevChapter',
            'nextChapter',
            'isBookmarked'
        ));
    }
}
