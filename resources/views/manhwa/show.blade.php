<a href="{{ route('manhwa.index') }}">← Kembali ke Katalog</a>

<h1>{{ $manhwa->title }}</h1>
<img src="{{ $manhwa->cover_image }}" alt="{{ $manhwa->title }}" width="200">
<p><strong>Author:</strong> {{ $manhwa->author ?? '-' }} | <strong>Status:</strong> {{ $manhwa->status }}</p>
<p>{{ $manhwa->synopsis }}</p>

<h2>Daftar Chapter</h2>
<ul>
    @foreach ($manhwa->chapters as $chapter)
        <li>
            <a href="{{ route('manhwa.read', [$manhwa->slug, $chapter->chapter_number]) }}">
                Chapter {{ $chapter->chapter_number }} — {{ $chapter->title ?? '' }}
            </a>
        </li>
    @endforeach
</ul>