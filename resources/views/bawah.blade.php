<div class="bawah">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg> Beranda</a>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7V6a2 2 0 1 1 2-2"/><path d="M12 7l9 7.5c1 .8.4 2.5-1 2.5H4c-1.4 0-2-1.700-1-2.5z"/></svg> Koleksi</a>
    @if(auth()->user()?->is_admin)
        <a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'on' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/><circle cx="9" cy="7" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="8" cy="17" r="2"/></svg> Admin</a>
    @else
        @auth
            <a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg> Pesanan
                @php($baru = \App\Models\Rental::where('user_id', auth()->id())->where('notif', true)->count())
                @if($baru) <b class="angka">{{ $baru }}</b> @endif
            </a>
        @endauth
        <a href="#kontak"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.600 7.100L4 20l1-4.500A8 8 0 1 1 21 12z"/></svg> Kontak</a>
    @endif
    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5v16h5"/><path d="M15 8l4 4-4 4"/><path d="M19 12H9"/></svg> Keluar</button>
        </form>
    @else
        <a href="{{ route('login') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg> Masuk</a>
    @endauth
</div>
<style>
.bawah{display:none}
@media(max-width:700px){
.bawah{display:flex;position:fixed;left:10px;right:10px;bottom:10px;z-index:100;padding:8px 6px;background:#1b0a0d;border:1px solid rgba(229,185,92,.45);border-radius:26px;box-shadow:0 10px 30px rgba(0,0,0,.35)}
.bawah>a,.bawah>form{flex:1}
.bawah a,.bawah button{display:flex;flex-direction:column;align-items:center;gap:2px;width:100%;padding:6px 0;border:0;border-radius:18px;background:none;color:#fffaf0;font:600 11px sans-serif;text-decoration:none;cursor:pointer}
.bawah svg{width:22px;height:22px;fill:none;stroke:#e5b95c;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
.bawah a.on svg{stroke:#1b0a0d}
.bawah a.on{background:#e5b95c;color:#1b0a0d}
body{padding-bottom:90px !important}
.navbar nav,nav:not(.bawah) > div,.burger{display:none !important}
a[href^="https://wa.me/"][style*="position:fixed"]{bottom:96px !important}
}
.bawah a{position:relative}
.bawah .angka{position:absolute;top:0;left:calc(50% + 4px);min-width:18px;padding:1px 5px;border-radius:99px;background:#d62839;color:#fff;font-size:11px;text-align:center}
</style>
