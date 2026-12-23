<div class="judul">
    <div>
        <div class="atas">{{ $atas }}</div>
        <h1>{{ $judul }}</h1>
        <p>{{ $sub }}</p>
    </div>
    @isset($link)<a href="{{ $link }}" class="btn biru">{{ $tombol }}</a>@endisset
</div>
