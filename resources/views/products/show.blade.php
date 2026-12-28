@extends('layouts.app')
@section('title', $product->name)
@section('content')
<style>
.pd{max-width:960px;margin:0 auto;padding:40px 20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px;align-items:start}
.pd-frame{position:relative;aspect-ratio:3/4;background:#f3eee6;border-radius:18px;overflow:hidden}
.pd-frame img,.pd-frame video,.pd-empty{position:absolute;inset:0;width:100%;height:100%;object-fit:contain}
.pd-empty{display:grid;place-items:center}
.pd-frame [hidden]{display:none}
.pd-tabs{display:flex;justify-content:center;gap:8px;margin-top:12px}
.pd-tabs button{font:inherit;padding:8px 24px;border-radius:99px;border:1px solid #cbbfae;background:#fff;color:#333;cursor:pointer}
.pd-tabs button.on{background:#333;border-color:#333;color:#fff}
.pd-card{background:#fff;color:#333;border:1px solid #e8e0d4;border-radius:18px;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.06)}
.pd-card h1{margin:0 0 8px}
.pd-card form{display:grid;gap:12px;margin-top:20px;border-top:1px solid #eee;padding-top:20px}
.pd-card select,.pd-card input{display:block;box-sizing:border-box;width:100%;margin-top:4px;padding:11px;border:1px solid #d8cfc0;border-radius:10px;font:inherit}
.pd-card .button{border:0;cursor:pointer;text-align:center}
</style>

<section class="pd">
    <div>
        <div class="pd-frame">
            @if($product->image)
                <img id="pd-foto" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
            @elseif(!$product->video)
                <div class="pd-empty">ACEH RENT</div>
            @endif
            @if($product->video)
                <video id="pd-video" controls playsinline preload="metadata" src="{{ asset('storage/'.$product->video) }}" @if($product->image) hidden @endif></video>
            @endif
        </div>
        @if($product->image && $product->video)
            <div class="pd-tabs">
                <button type="button" class="on" data-show="pd-foto">Foto</button>
                <button type="button" data-show="pd-video">Video</button>
            </div>
        @endif
    </div>

    <div class="pd-card">
        <h1>{{ $product->name }}</h1>
        <h2>Rp {{ number_format($product->daily_price, 0, ',', '.') }} <small>/ hari</small></h2>
        <p>{{ $product->description ?: 'Busana adat Aceh pilihan untuk momen istimewa Anda.' }}</p>
        @foreach($errors->all() as $error)<p style="color:#b00020">{{ $error }}</p>@endforeach

        @auth
        <form method="POST" action="{{ route('rentals.store', $product) }}">
            @csrf
            <label>Ukuran
                <select name="size_id" required>
                    @foreach($product->sizes->where('stock', '>', 0) as $size)<option value="{{ $size->id }}" @selected(old('size_id') == $size->id)>{{ $size->size_label }}</option>@endforeach
                </select>
            </label>
            <label>Mulai sewa<input type="date" name="start_date" min="{{ today()->toDateString() }}" value="{{ old('start_date') }}" required></label>
            <label>Selesai<input type="date" name="end_date" min="{{ today()->toDateString() }}" value="{{ old('end_date') }}" required></label>
            <p id="pd-penuh" style="margin:0;font-size:14px"></p>
            <p id="pd-total" style="margin:0;font-weight:700"></p>
            <button class="button">Sewa sekarang</button>
        </form>
        @else
        <p><a class="button" href="{{ route('login') }}">Masuk untuk menyewa</a></p>
        @endauth
    </div>
</section>

@php($ulasan = \App\Models\Rental::with('user')->whereNotNull('rating')->whereHas('items', fn ($q) => $q->where('product_id', $product->id))->latest()->get())
<section style="max-width:920px;margin:0 auto 40px;padding:0 20px">
    <h2>Ulasan penyewa</h2>
    @if($ulasan->count())
        <p><b style="color:#e5a82e">★ {{ number_format($ulasan->avg('rating'), 1) }}</b> dari {{ $ulasan->count() }} ulasan</p>
    @endif
    @forelse($ulasan as $u)
        <div style="background:#fff;border:1px solid #e8e0d4;border-radius:14px;padding:16px;margin-top:10px">
            <b>{{ $u->user?->name }}</b>
            <span style="color:#e5a82e">{{ str_repeat('★', $u->rating) }}</span>
            <p style="margin:6px 0 0">{{ $u->review }}</p>
        </div>
    @empty
        <p>Belum ada ulasan.</p>
    @endforelse
</section>

<script>
document.querySelectorAll('.pd-tabs button').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        var video = document.getElementById('pd-video');
        var pakaiVideo = tombol.dataset.show === 'pd-video';
        document.getElementById('pd-foto').hidden = pakaiVideo;
        video.hidden = !pakaiVideo;
        if (!pakaiVideo) video.pause();
        document.querySelectorAll('.pd-tabs button').forEach(function (b) { b.classList.toggle('on', b === tombol); });
    });
});

(function () {
    var ukuran = document.querySelector('.pd-card [name=size_id]');
    if (!ukuran) return;
    var mulai = document.querySelector('.pd-card [name=start_date]');
    var selesai = document.querySelector('.pd-card [name=end_date]');
    var tombol = document.querySelector('.pd-card form .button');
    var info = document.getElementById('pd-total');
    var daftar = document.getElementById('pd-penuh');
    var penuh = @json($penuh);
    var harga = @json((float) $product->daily_price);

    function tampil(t) { return t.split('-').reverse().join('/'); }

    function cek() {
        var habis = penuh[ukuran.value] || [];
        daftar.textContent = habis.length ? 'Sudah penuh: ' + habis.map(tampil).join(', ') : '';
        selesai.min = mulai.value || mulai.min;
        info.textContent = '';
        info.style.color = '';
        tombol.disabled = false;
        tombol.style.opacity = 1;
        if (!mulai.value || !selesai.value || selesai.value < mulai.value) return;

        var bentrok = habis.some(function (t) { return t >= mulai.value && t <= selesai.value; });
        if (bentrok) {
            info.textContent = 'Tanggal ini sudah disewa, pilih tanggal lain.';
            info.style.color = '#b00020';
            tombol.disabled = true;
            tombol.style.opacity = .5;
            return;
        }
        var hari = Math.round((new Date(selesai.value) - new Date(mulai.value)) / 86400000) + 1;
        info.textContent = 'Total ' + hari + ' hari: Rp ' + (hari * harga).toLocaleString('id-ID');
    }

    [ukuran, mulai, selesai].forEach(function (el) { el.addEventListener('change', cek); });
    cek();
})();
</script>
@endsection
