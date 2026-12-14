<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Models\Chapters;

class DashboardController extends Controller
{
    public function index()
    {
        $totalManhwa = Manhwa::count();
        $totalChapter = Chapters::count();
        $manhwas = Manhwa::withCount('chapters')->latest()->get();

        return view('admin.dashboard', compact('totalManhwa', 'totalChapter', 'manhwas'));
    }
}