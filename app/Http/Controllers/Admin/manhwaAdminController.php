<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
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

    public function scrape(Request $request)
    {
        $validated = $request->validate([
            'manhwa_id' => ['required', 'exists:manhwas,id'],
        ]);

        $manhwa = Manhwa::findOrFail($validated['manhwa_id']);

        // Sesuaikan argumen/opsi command scraper kamu jika berbeda
        Artisan::call('scrape:shinigami', [
            '--slug' => $manhwa->slug,
        ]);

        return back()->with('status', 'Proses scrape untuk "' . $manhwa->title . '" selesai dijalankan.');
    }
}