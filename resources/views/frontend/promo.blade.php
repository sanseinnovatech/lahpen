<div class="container">
    <h1>{{ $diskon->judul }}</h1>
    <p>{!! $diskon->deskripsi !!}</p>
    <small>Posted on: {{ \Carbon\Carbon::parse($diskon->created_at)->translatedFormat('d F Y') }}</small>
</div>
