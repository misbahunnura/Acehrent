<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AcehRent') | Sewa Busana Adat Aceh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/acehrent.css') }}">
    @include('gaya')
</head>
<body>
<header class="navbar">
    <a class="brand" href="{{ route('home') }}"><span>✧</span> AcehRent<small>Sewa Busana Adat Aceh</small></a>
    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('products.index') }}">Koleksi</a>
        @if(!auth()->user()?->is_admin) <a href="{{ route('home') }}#cara">Cara Sewa</a> @endif
        @if(!auth()->user()?->is_admin) <a href="#kontak">Kontak</a> @endif
        @guest
            <a href="{{ route('login') }}">Masuk</a>
        @else
            @if(!auth()->user()?->is_admin) <a href="{{ route('rentals.index') }}">Pesanan @php($baru = \App\Models\Rental::where('user_id', auth()->id())->where('notif', true)->count()) @if($baru) <span style="background:#d62839;color:#fff;border-radius:99px;padding:1px 7px;font-size:11px;font-weight:700">{{ $baru }}</span> @endif </a> @endif
            @if(auth()->user()->is_admin)<a href="{{ route('admin') }}">Admin</a>@endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button style="background:none;border:0;cursor:pointer;font:inherit;color:inherit">Keluar</button></form>
        @endguest
    </nav>
    <a class="nav-cta" href="{{ route('products.index') }}">Jelajahi Koleksi</a>
</header>
<main>@yield('content')</main>
<section id="kontak" style="max-width:860px;margin:40px auto;padding:28px;background:#fff;border:1px solid #e8e0d4;border-radius:18px;text-align:center">
    <h2>Hubungi Kami</h2>
    <p><b>Alamat:</b> Sigli, Kabupaten Pidie, Aceh</p>
    <p><b>Jam buka:</b> Senin–Sabtu, 09.00–17.00 WIB</p>
    <p><a class="button" href="https://wa.me/6285269865318" target="_blank" rel="noopener">Chat WhatsApp</a></p>
</section>
<footer><div class="footer-brand">AcehRent <small>Melestarikan budaya, tampil istimewa.</small></div><p>© {{ date('Y') }} AcehRent. Dengan cinta untuk budaya Aceh.</p></footer>
@include('notif')
@include('bawah')
</body>
</html>
