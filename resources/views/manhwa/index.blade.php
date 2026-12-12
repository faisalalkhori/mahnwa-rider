<h1>Katalog Manhwa</h1>

<form method="GET" action="{{ route('manhwa.index') }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul manhwa...">
    <button type="submit">Cari</button>
</form>

<ul>
    @forelse ($manhwas as $manhwa)
        <li>
            <a href="{{ route('manhwa.show', $manhwa->slug) }}">
                <img src="{{ $manhwa->cover_image }}" alt="{{ $manhwa->title }}" width="100">
                <strong>{{ $manhwa->title }}</strong>
            </a>
            <span>({{ $manhwa->chapters_count }} chapter)</span>
        </li>
    @empty
        <li>Belum ada data manhwa.</li>
    @endforelse
</ul>

{{ $manhwas->links() }}