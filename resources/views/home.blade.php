<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AcehRent | Sewa Busana Adat Aceh</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--malam:#1b0a0d;--merah:#8e1524;--emas:#e5b95c;--gading:#fffaf0}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:Manrope,sans-serif;background:var(--gading);color:var(--malam);line-height:1.7}
h1,h2,h3{font-family:'Cormorant Garamond',serif;line-height:1.1}
a{color:inherit;text-decoration:none}
a:focus-visible,button:focus-visible{outline:3px solid var(--emas);outline-offset:3px}
nav{display:flex;flex-wrap:wrap;justify-content:space-between;gap:14px;padding:20px 6%;background:var(--malam);color:var(--gading)}
nav b{font:700 28px 'Cormorant Garamond',serif;color:var(--emas)}
nav div{display:flex;flex-wrap:wrap;gap:26px;align-items:center;font-size:14px}
.hero{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:center;padding:50px 6% 80px;background:radial-gradient(circle at 75% 45%,var(--merah),var(--malam) 65%);color:var(--gading)}
h1{font-size:clamp(48px,6.5vw,92px)}
.hero p{max-width:440px;margin:22px 0 30px;opacity:.85}
.btn{display:inline-block;border:1px solid var(--emas);border-radius:40px;padding:13px 28px;background:var(--emas);color:var(--malam);font:700 14px Manrope,sans-serif;cursor:pointer;margin:0 8px 8px 0}
.btn.tipis{background:none;color:var(--gading)}
.panggung{display:flex;justify-content:center;gap:18px;align-items:flex-start}
.bingkai{width:48%;max-width:270px;aspect-ratio:3/4;padding:8px;border:1px solid var(--emas);border-radius:200px 200px 14px 14px}
.bingkai+.bingkai{margin-top:50px}
.bingkai video{width:100%;height:100%;object-fit:cover;object-position:center 30%;border-radius:200px 200px 8px 8px;display:block}
.songket{height:22px;background:linear-gradient(135deg,var(--emas) 25%,transparent 25%) 0 0/22px 22px,linear-gradient(225deg,var(--emas) 25%,var(--malam) 25%) 0 0/22px 22px}
section{padding:80px 6%}
h2{font-size:clamp(34px,4.5vw,52px);text-align:center;margin-bottom:40px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:22px;max-width:1150px;margin:auto}
.kartu{display:flex;flex-direction:column;justify-content:flex-end;aspect-ratio:3/4;padding:22px;border-radius:160px 160px 14px 14px;background:linear-gradient(160deg,var(--merah),var(--malam));color:var(--gading);text-align:center;border:1px solid var(--emas);transition:transform .25s}
.kartu:hover{transform:translateY(-6px)}
.kartu h3{font-size:25px}
.langkah{background:var(--merah);color:var(--gading);text-align:center}
.langkah b{display:block;font:700 28px 'Cormorant Garamond',serif;color:var(--emas)}
.kosong{text-align:center;grid-column:1/-1}
footer{background:var(--malam);color:var(--gading);text-align:center;padding:40px 6%}
@media(max-width:800px){.hero{grid-template-columns:1fr}}
.langkah .grid>div{background:rgba(255,250,240,.08);border:1px solid rgba(229,185,92,.5);border-radius:120px 120px 18px 18px;padding:28px 18px;transition:opacity .7s,transform .7s}
.langkah .ikon{display:grid;place-items:center;width:76px;height:76px;margin:0 auto 14px;border-radius:50%;background:var(--emas);font-size:34px;animation:melayang 2.4s ease-in-out infinite}
.langkah.siap .grid>div{opacity:0;transform:translateY(50px)}
.langkah.siap.tampil .grid>div{opacity:1;transform:none}
.langkah.tampil .grid>div:nth-child(2){transition-delay:.25s}
.langkah.tampil .grid>div:nth-child(3){transition-delay:.5s}
.langkah.tampil .grid>div:nth-child(4){transition-delay:.75s}
.langkah .grid>div:nth-child(2) .ikon{animation-delay:.3s}
.langkah .grid>div:nth-child(3) .ikon{animation-delay:.6s}
.langkah .grid>div:nth-child(4) .ikon{animation-delay:.9s}
@keyframes melayang{50%{transform:translateY(-10px) scale(1.06)}}
@media(prefers-reduced-motion:reduce){.langkah .ikon{animation:none}.langkah .grid>div{transition:none}}
@media(max-width:700px){
nav{flex-direction:column;align-items:center;padding:14px 4%}
nav div{justify-content:center;gap:8px 16px;font-size:13px}
.hero{padding:28px 6% 44px;text-align:center;gap:24px}
h1{font-size:40px}
.hero p{margin:14px auto 20px}
.bingkai+.bingkai{margin-top:28px}
section{padding:48px 5%}
h2{margin-bottom:24px}
.grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.kartu{padding:14px 8px;border-radius:90px 90px 12px 12px}
.kartu h3{font-size:19px}
.langkah .grid>div{padding:20px 10px;border-radius:80px 80px 14px 14px}
.langkah .ikon{width:56px;height:56px;font-size:26px}
body{padding-bottom:70px}
}
nav{align-items:center}
nav div{gap:6px;padding:6px;background:rgba(255,250,240,.06);border:1px solid rgba(229,185,92,.35);border-radius:99px;justify-content:center}
nav div a,nav div form button{display:inline-block;padding:8px 16px;border-radius:99px;transition:background .2s,color .2s}
nav div a:hover{background:var(--emas);color:var(--malam)}
nav div form button{background:var(--emas)!important;color:var(--malam)!important;font-weight:700!important}
@media(max-width:700px){
nav div{display:grid;grid-template-columns:repeat(3,1fr);width:100%;gap:6px;padding:10px;border-radius:22px;text-align:center}
nav div a{padding:9px 4px;background:rgba(255,250,240,.08)}
nav div form{grid-column:1/-1}
nav div form button{width:100%;padding:10px}
}
.burger{display:none}
@media(max-width:700px){
nav{flex-direction:row;flex-wrap:wrap;justify-content:space-between;align-items:center;padding:12px 6%}
.burger{display:block;width:42px;height:42px;border-radius:50%;border:1px solid var(--emas);background:none;color:var(--emas);font-size:20px;cursor:pointer}
nav div{display:none;flex-basis:100%;border-radius:18px}
nav.buka div{display:grid;grid-template-columns:1fr 1fr}
}
</style>
</head>
<body>
<nav>
  <b>AcehRent</b>
  <div>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('products.index') }}">Koleksi</a>
    <a href="#kategori">Kategori</a>
    @if(!auth()->user()?->is_admin)
      <a href="#cara">Cara Sewa</a>
      <a href="#kontak">Kontak</a>
    @endif
    @guest
      <a href="{{ route('login') }}">Masuk</a>
    @else
      @if(auth()->user()->is_admin)
        <a href="{{ route('admin') }}">Admin</a>
      @else
        <a href="{{ route('rentals.index') }}">Pesanan @php($baru = \App\Models\Rental::where('user_id', auth()->id())->where('notif', true)->count()) @if($baru) <span style="background:#d62839;color:#fff;border-radius:99px;padding:1px 7px;font-size:11px;font-weight:700">{{ $baru }}</span> @endif </a>
      @endif
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="background:none;border:0;color:#e5b95c;cursor:pointer;font:inherit">Keluar</button>
      </form>
    @endguest
  </div>
</nav>

<header class="hero">
  <div>
    <h1>Anggun dalam warisan Aceh</h1>
    <p>Sewa busana adat Aceh untuk pernikahan, wisuda, dan hari istimewa keluarga. Pilih, tentukan tanggal, lalu kenakan.</p>
    <a class="btn" href="{{ route('products.index') }}">Lihat koleksi</a>
    <a class="btn tipis" href="{{ route('temukan') }}">✨ Temukan busanamu</a>
    <a class="btn tipis" href="{{ route('cerita') }}">📖 Cerita busana</a>
    <a class="btn tipis" href="{{ route('kamar') }}">🪞 Kamar pas</a>
    <button type="button" class="btn tipis" onclick="const v=document.querySelector('video');v.muted=!v.muted;v.play();this.textContent=v.muted?'🔇 Nyalakan suara':'🔊 Matikan suara'">🔇 Nyalakan suara</button>
  </div>
  <div class="panggung">
    <div class="bingkai"><video autoplay muted loop playsinline src="{{ asset('videos/hero.mp4') }}"></video></div>
    <div class="bingkai"><video autoplay muted loop playsinline src="{{ asset('videos/hero2.mp4') }}"></video></div>
  </div>
</header>
<div class="songket"></div>

<section id="kategori">
  <h2>Pilih dari daerahmu</h2>
  <div class="grid">
    @foreach(['Aceh Tamiang','Aneuk Jamee','Gayo','Aksesoris'] as $nama)
      <a class="kartu" href="{{ route('products.index', ['category' => \Illuminate\Support\Str::slug($nama)]) }}"><h3>{{ $nama }}</h3></a>
    @endforeach
  </div>
</section>

<section style="padding-top:0">
  <h2>Koleksi terbaru</h2>
  <div class="grid">
    @forelse($products as $product)
      <a class="kartu" href="{{ route('products.show', $product) }}"><h3>{{ $product->name }}</h3>Rp {{ number_format($product->daily_price, 0, ',', '.') }} / hari</a>
    @empty
      <p class="kosong">Koleksi sedang disiapkan.</p>
    @endforelse
  </div>
</section>

<section class="langkah" id="cara">
  <h2>Cara sewa</h2>
  <div class="grid">
    <div><span class="ikon" aria-hidden="true">👗</span><b>1. Pilih busana</b>Cari yang cocok dengan acaramu.</div>
    <div><span class="ikon" aria-hidden="true">📅</span><b>2. Tentukan tanggal</b>Atur hari sewa dan ukuran.</div>
    <div><span class="ikon" aria-hidden="true">✅</span><b>3. Konfirmasi</b>Tunggu pesananmu disetujui.</div>
    <div><span class="ikon" aria-hidden="true">✨</span><b>4. Kenakan</b>Nikmati hari istimewamu.</div>
  </div>
</section>
<div class="songket"></div>

<section id="kontak" style="min-height:70vh;display:flex;flex-direction:column;justify-content:center;text-align:center">
  <h2>Hubungi Kami</h2>
  <p><b>Alamat:</b> Sigli, Kabupaten Pidie, Aceh</p>
  <p><b>Jam buka:</b> Senin–Sabtu, 09.00–17.00 WIB</p>
  <p style="margin-top:20px"><a class="btn" href="https://wa.me/6285269865318" target="_blank" rel="noopener">Chat WhatsApp</a></p>
</section>
<footer>AcehRent, sewa busana adat Aceh</footer>
@include('notif')
<script>
(function () {
    const bagian = document.getElementById('cara');
    if (!bagian || !window.IntersectionObserver) return;
    bagian.classList.add('siap');
    new IntersectionObserver(function (e) {
        bagian.classList.toggle('tampil', e[0].isIntersecting);
    }, {threshold: 0.2}).observe(bagian);
})();
</script>
@include('bawah')
</body>
</html>
