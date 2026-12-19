<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(): View
    {
        if (! Auth::check()) {
            return view('manhwa.library', [
                'bookmarks' => collect(),
            ]);
        }

        $bookmarks = Auth::user()
            ->bookmarks()
            ->with(['manhwa' => function ($query) {
                $query->withCount('chapters')
                    ->with(['chapters' => function ($chQuery) {
                        $chQuery->orderBy('chapter_number', 'desc')->limit(1);
                    }]);
            }])
            ->latest()
            ->paginate(24);

        return view('manhwa.library', compact('bookmarks'));
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'manhwa_id' => ['required', 'integer', 'exists:manhwas,id'],
        ]);

        $userId = Auth::id();
        $manhwaId = (int) $validated['manhwa_id'];

        $existing = Bookmark::where('user_id', $userId)
            ->where('manhwa_id', $manhwaId)
            ->first();

        if ($existing) {
            $existing->delete();
            $bookmarked = false;
            $message = 'Manhwa dihapus dari Pustaka.';
        } else {
            Bookmark::create([
                'user_id' => $userId,
                'manhwa_id' => $manhwaId,
            ]);
            $bookmarked = true;
            $message = 'Manhwa disimpan ke Pustaka.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'bookmarked' => $bookmarked,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
