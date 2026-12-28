@extends('layouts.app')
@section('title', 'Temukan Busanamu')
@section('content')
<style>
.tm{max-width:760px;margin:auto;padding:32px 16px}
.tm fieldset{border:0;background:#fff;border-radius:22px;padding:22px;margin:0 0 18px;box-shadow:0 12px 30px rgba(80,13,32,.1)}
.tm legend{float:left;width:100%;font:700 22px 'Playfair Display',serif;color:#500d20;margin-bottom:14px}
.tm .pilihan{clear:both;display:flex;flex-wrap:wrap;gap:10px}
.tm input{position:absolute;opacity:0}
.tm label span{display:block;padding:12px 22px;border:1px solid #e5b95c;border-radius:99px;cursor:pointer}
.tm input:checked+span{background:#500d20;color:#fff;border-color:#500d20}
.tm input:focus-visible+span{outline:3px solid #e5b95c}
.tm-kirim{text-align:center}
</style>
<section class="page-intro"><h1>Temukan Busanamu</h1><p>Jawab tiga pertanyaan, kami carikan yang cocok.</p></section>
<form class="tm" method="GET" action="{{ route('temukan') }}">
    @foreach([
        ['acara', '1. Untuk acara apa?', ['Pernikahan' => 'Pernikahan', 'Wisuda' => 'Wisuda', 'Acara adat' => 'Acara adat']],
        ['daerah', '2. Busana daerah mana?', $daerah->pluck('name', 'slug')->put('semua', 'Belum tahu')->all()],
        ['budget', '3. Budget per hari?', ['150000' => 'Sampai Rp 150.000', '250000' => 'Sampai Rp 250.000', 'bebas' => 'Bebas']],
    ] as [$nama, $tanya, $opsi])
        <fieldset>
            <legend>{{ $tanya }}</legend>
            <div class="pilihan">
                @foreach($opsi as $nilai => $label)
                    <label><input type="radio" name="{{ $nama }}" value="{{ $nilai }}" @checked(request($nama) == $nilai) required><span>{{ $label }}</span></label>
                @endforeach
            </div>
        </fieldset>
    @endforeach
    <div class="tm-kirim"><button class="button">Cari busanaku ✨</button></div>
</form>

@if($hasil !== null)
<section class="section" id="hasil">
    <h2 style="text-align:center">Untuk {{ strtolower(request('acara')) }}-mu</h2>
    <div class="product-grid">
        @forelse($hasil as $product)
            <article class="product-card">
                <div class="product-image">@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">@else<div class="image-placeholder">ACEH RENT</div>@endif</div>
                <div class="product-info">
                    <small>{{ $product->category?->name }}</small>
                    <h3>{{ $product->name }}</h3>
                    <p>Rp {{ number_format($product->daily_price, 0, ',', '.') }} / hari</p>
                    <a href="{{ route('products.show', $product) }}">Lihat Detail →</a>
                </div>
            </article>
        @empty
            <p>Belum ada yang cocok. Coba naikkan budget atau pilih "Belum tahu".</p>
        @endforelse
    </div>
</section>
<script>document.getElementById('hasil').scrollIntoView({behavior: 'smooth'});</script>
@endif
@endsection
