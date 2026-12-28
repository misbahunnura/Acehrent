@extends('layouts.app')
@section('title', 'Cerita di Balik Busana')
@section('content')
<style>
.cr{max-width:720px;margin:auto;padding:28px 16px}
.cr details{background:#fff;border-left:5px solid #e5b95c;border-radius:16px;padding:18px;margin-bottom:12px;box-shadow:0 10px 26px rgba(80,13,32,.1)}
.cr summary{cursor:pointer;font:700 20px 'Playfair Display',serif;color:#500d20}
.cr details[open] p{animation:cr .5s ease}
@keyframes cr{from{opacity:0;transform:translateY(-8px)}}
</style>
<section class="page-intro"><h1>Cerita di Balik Busana</h1><p>Ketuk satu bagian untuk membaca maknanya. Contoh: Linto Baro, busana pengantin pria Aceh.</p></section>
@php($gm = 'https://www.gramedia.com/literasi/pakaian-adat-aceh/')
@php($it = 'https://www.indonesia.travel/gb/en/travel-ideas/culture/baju-linto-baro')
<div class="cr">
    @foreach([
        ['Kupiah Meukeutop', 'Penutup kepala khas Aceh yang mencerminkan kuatnya pengaruh Islam dalam budaya Aceh.', $gm],
        ['Warna hitam', 'Melambangkan keteguhan dan kebijaksanaan seorang pria dalam membangun rumah tangga.', $it],
        ['Sulaman emas', 'Menggambarkan kejayaan serta kebesaran adat dan tradisi Aceh.', 'https://www.indonesia.travel/my-zh-cn/travel-ideas/culture/baju-linto-baro'],
        ['Rencong', 'Simbol keberanian, identitas diri, dan ketangguhan rakyat Aceh.', $gm],
    ] as [$judul, $makna, $sumber])
        <details>
            <summary>{{ $judul }}</summary>
            <p>{{ $makna }}</p>
            <small><a href="{{ $sumber }}" target="_blank" rel="noopener">Sumber</a></small>
        </details>
    @endforeach
</div>
@endsection
