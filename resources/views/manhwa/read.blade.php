<a href="{{ route('manhwa.show', $manhwa->slug) }}">← Detail {{ $manhwa->title }}</a>

<h1>{{ $manhwa->title }} — Chapter {{ $chapter->chapter_number }}</h1>

<div>
    @if ($prevChapter)
        <a href="{{ route('manhwa.read', [$manhwa->slug, $prevChapter->chapter_number]) }}">← Chapter {{ $prevChapter->chapter_number }}</a>
    @endif

    @if ($nextChapter)
        <a href="{{ route('manhwa.read', [$manhwa->slug, $nextChapter->chapter_number]) }}">Chapter {{ $nextChapter->chapter_number }} →</a>
    @endif
</div>

<div>
    @foreach ($chapter->pages as $page)
        <img src="{{ $page->image_path }}" alt="Halaman {{ $page->page_number }}" style="display:block; max-width:100%; margin: 0 auto;">
    @endforeach
</div>