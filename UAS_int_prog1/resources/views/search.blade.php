<div>
    @forelse ($daftarlagu as $song)
        <p>{{ $song->title }}</p>
        <iframe width="420" height="315"
        src="{{$song->youtube_url}}">
</iframe>
    @empty
        <p>Tidak ada lagu untuk artis ini.</p>
    @endforelse
</div>
<a href="{{ url('/') }}">Kembali ke Beranda</a>
