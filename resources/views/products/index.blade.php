@extends('layouts.app')
@section('title', 'Koleksi Busana')
@section('content')
<style>
select.pilih{-webkit-appearance:none;appearance:none;font:inherit;font-size:15px;color:#3b2420;cursor:pointer;margin:4px;padding:12px 44px 12px 20px;border:1px solid #eadfce;border-radius:99px;box-shadow:0 4px 14px rgba(90,45,30,.08);transition:.2s;
background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%238a3b2e' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 18px center}
select.pilih:hover{border-color:#c99a5b;box-shadow:0 6px 18px rgba(90,45,30,.15);transform:translateY(-1px)}
select.pilih:focus{outline:2px solid #c99a5b;outline-offset:2px}
</style>
<section class="page-intro"><span class="eyebrow">ACEHRENT COLLECTION</span><h1>Koleksi Busana Adat</h1><p>Temukan busana istimewa untuk setiap perayaan.</p></section>
<section class="section">
<form class="search-form" method="GET"><input name="q" value="{{ request('q') }}" placeholder="Cari nama busana...">
<select name="category" class="pilih"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>@endforeach</select>
<select name="ukuran" class="pilih"><option value="">Semua ukuran</option>@foreach($sizes as $u)<option value="{{ $u }}" @selected(request('ukuran') === $u)>{{ $u }}</option>@endforeach</select>
<select name="urut" class="pilih"><option value="">Terbaru</option><option value="murah" @selected(request('urut') === 'murah')>Termurah</option><option value="mahal" @selected(request('urut') === 'mahal')>Termahal</option></select>
<button class="button">Cari Koleksi</button>
<a href="{{ route('products.index') }}">Reset</a></form>
<div class="product-grid">
@forelse($products as $product)
<article class="product-card"><div class="product-image">@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">@else<div class="image-placeholder">ACEH RENT</div>@endif</div><div class="product-info"><small>{{ $product->category?->name }}</small><h3>{{ $product->name }}</h3><p>Rp {{ number_format($product->daily_price, 0, ',', '.') }} <small>/ hari</small></p><a href="{{ route('products.show', $product) }}">Lihat Detail →</a></div></article>
@empty <p class="empty">Produk tidak ditemukan.</p> @endforelse
</div>{{ $products->links() }}
</section>
@endsection
