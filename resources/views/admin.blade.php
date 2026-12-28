@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<style>
.pn{max-width:860px;margin:auto;padding:32px 20px}
.pn h2{margin-top:36px}
.pn-card{background:#fff;border:1px solid #e8e0d4;border-radius:16px;padding:18px;margin-top:14px;box-shadow:0 6px 18px rgba(0,0,0,.05)}
.pn-row{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
.pn input:not([type=file]):not([type=checkbox]),.pn select,.pn textarea{padding:9px;border:1px solid #d8cfc0;border-radius:9px;font:inherit;box-sizing:border-box;max-width:100%}
.pn button:not(.button){padding:8px 16px;border:1px solid #cbbfae;border-radius:99px;background:#fff;color:#333;font:inherit;cursor:pointer}
.pn button.merah{color:#b00020;border-color:#e3b4bc}
.pn summary{cursor:pointer;font-weight:700}
.pn-badge{display:inline-block;padding:3px 12px;border-radius:99px;font-size:13px;background:#eee;color:#333}
.pn-badge.pending{background:#fdf0c8}.pn-badge.approved{background:#d8f0d8}.pn-badge.done{background:#dbe8fa}.pn-badge.rejected,.pn-badge.cancelled{background:#f8dcdc}
.pn{max-width:900px}
.pn-form{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:16px}
.pn-f{display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:600;color:#6b4a3f}
.pn-f input:not([type=file]),.pn-f select,.pn-f textarea{width:100%;font-weight:400;background:#fffaf5}
.pn-f input[type=file]{width:100%;font-size:13px;padding:10px;border:1px dashed #cbbfae;border-radius:10px;box-sizing:border-box}
.pn-full{grid-column:1/-1}
.pn-stok{display:grid;grid-template-columns:repeat(auto-fit,minmax(90px,1fr));gap:10px}
.pn summary{display:flex;align-items:center;gap:12px;list-style:none}
.pn summary::after{content:"▾";margin-left:auto;color:#8a3b2e}
.pn details[open]>summary::after{content:"▴"}
.pn summary img{width:44px;height:56px;object-fit:cover;border-radius:8px}
.pn-tab{display:flex;flex-wrap:wrap;gap:8px;margin:22px 0 6px}
.pn .pn-tab button.aktif{background:#500d20;border-color:#500d20;color:#fff}
.pn [hidden]{display:none}
</style>
<section class="pn">
    <h1>Halaman admin</h1>
    @if(session('sukses'))<p style="color:green">{{ session('sukses') }}</p>@endif
    @foreach($errors->all() as $error)<p style="color:#b00020">{{ $error }}</p>@endforeach

    @php
        $ringkasan = [
            'Menunggu' => $rentals->where('status', 'pending')->count(),
            'Sedang disewa' => $rentals->where('status', 'approved')->filter(fn ($r) => $r->start_date->lte(today()))->count(),
            'Total pendapatan' => 'Rp '.number_format($rentals->whereIn('status', ['approved', 'done'])->sum(fn ($r) => $r->total_amount + $r->late_fee), 0, ',', '.'),
        ];
    @endphp
    <div style="display:flex;flex-wrap:wrap;gap:12px;margin:20px 0">
        @foreach($ringkasan as $judul => $nilai)<div class="pn-card" style="flex:1;min-width:180px">{{ $judul }}<br><b style="font-size:24px">{{ $nilai }}</b></div>@endforeach
    </div>

    <div class="pn-tab">
        <button type="button" data-tab="pesanan">Pesanan ({{ $rentals->count() }})</button>
        <button type="button" data-tab="produk">Produk ({{ $products->count() }})</button>
    </div>

    <div data-panel="produk" hidden>
    <details class="pn-card"><summary>+ Tambah produk</summary>
    <form method="POST" action="{{ route('admin.products') }}" enctype="multipart/form-data" class="pn-form">
        @csrf
        <label class="pn-f">Kategori<select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
        <label class="pn-f">Nama busana<input name="name" value="{{ old('name') }}" required></label>
        <label class="pn-f">Harga per hari (Rp)<input type="number" name="daily_price" min="0" value="{{ old('daily_price') }}" required></label>
        <label class="pn-f">Foto (maks 2 MB)<input type="file" name="image" accept="image/*"></label>
        <div class="pn-full pn-stok">@foreach(['S','M','L','All size'] as $u)<label class="pn-f">Stok {{ $u }}<input type="number" name="stok[{{ $u }}]" min="0" value="0"></label>@endforeach</div>
        <div class="pn-full"><button class="button">Simpan produk</button></div>
    </form>
    </details>

    <h2 style="margin-top:40px">Edit produk</h2>
    @forelse($products as $product)
        <details class="pn-card">
        <summary>@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="">@endif {{ $product->name }} @unless($product->is_active)<span class="pn-badge rejected">Disembunyikan</span>@endunless</summary>
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="pn-form">
            @csrf @method('PATCH')
            <label class="pn-f">Nama busana<input name="name" value="{{ $product->name }}" required></label>
            <label class="pn-f">Harga per hari (Rp)<input type="number" name="daily_price" value="{{ (int) $product->daily_price }}" min="0" required></label>
            <label class="pn-f pn-full">Deskripsi<textarea name="description" rows="3">{{ $product->description }}</textarea></label>
            <div class="pn-full pn-stok">@foreach(collect(['S','M','L','All size'])->merge($product->sizes->pluck('size_label'))->unique() as $u)<label class="pn-f">Stok {{ $u }}<input type="number" name="stok[{{ $u }}]" min="0" value="{{ $product->sizes->firstWhere('size_label', $u)?->stock ?? 0 }}"></label>@endforeach</div>
            <label class="pn-f">Ganti foto<input type="file" name="image" accept="image/*"></label>
            <label class="pn-f">Video MP4 (maks 20 MB)<input type="file" name="video" accept="video/mp4"></label>
            <div class="pn-full pn-row">
                @if($product->image)<label><input type="checkbox" name="hapus_foto" value="1"> Hapus foto</label>@endif
                @if($product->video)<label><input type="checkbox" name="hapus_video" value="1"> Hapus video</label>@endif
            </div>
            <div class="pn-full"><button class="button">Simpan perubahan</button></div>
        </form>
        <div class="pn-row" style="margin-top:12px;border-top:1px solid #eee;padding-top:12px">
            <form method="POST" action="{{ route('admin.products.toggle', $product) }}">@csrf @method('PATCH')<button>{{ $product->is_active ? 'Sembunyikan' : 'Tampilkan lagi' }}</button></form>
            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="merah">Hapus produk</button></form>
        </div>
        </details>
    @empty
        <p>Belum ada produk.</p>
    @endforelse

    </div>

    <div data-panel="pesanan">
    <div class="pn-tab">
        @foreach(['semua'=>'Semua','pending'=>'Menunggu','approved'=>'Disetujui','done'=>'Selesai','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'] as $kode => $label)
            <button type="button" data-saring="{{ $kode }}">{{ $label }} ({{ $kode === 'semua' ? $rentals->count() : $rentals->where('status', $kode)->count() }})</button>
        @endforeach
    </div>
    @forelse($rentals as $rental)
        <div class="pn-card" data-status="{{ $rental->status }}">
            <b>{{ $rental->rental_code }}</b> <span class="pn-badge {{ $rental->status }}">{{ ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','done'=>'Selesai','cancelled'=>'Dibatalkan'][$rental->status] ?? $rental->status }}</span>
            <p>{{ $rental->user?->name }}
                @if($rental->user?->phone), <a href="https://wa.me/{{ preg_replace(['/\D/', '/^0/'], ['', '62'], $rental->user->phone) }}" target="_blank" rel="noopener">{{ $rental->user->phone }}</a><br>{{ $rental->user->address }}@endif</p>
            @foreach($rental->items as $item)<p>{{ $item->product->name }}, ukuran {{ $item->size?->size_label }}</p>@endforeach
            <p>{{ $rental->start_date->format('d-m-Y') }} sampai {{ $rental->end_date->format('d-m-Y') }}, Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
            @if($rental->status === 'rejected' && $rental->reject_reason)<p>Alasan ditolak: {{ $rental->reject_reason }}</p>@endif
            @if($rental->late_fee > 0)<p style="color:#b00020">Denda terlambat: Rp {{ number_format($rental->late_fee, 0, ',', '.') }}</p>@endif
            @if($rental->payment_proof)<p><a href="{{ route('payment.show', $rental) }}" target="_blank">Lihat bukti transfer</a></p>@else<p>Belum ada bukti transfer.</p>@endif
            @if(in_array($rental->status, ['approved', 'done']))<p><a href="{{ route('rentals.cetak', $rental) }}" target="_blank">Cetak bukti sewa</a></p>@endif
            @if(in_array($rental->status, ['pending', 'approved']))
            <form method="POST" action="{{ route('admin.status', $rental) }}" class="pn-row">
                @csrf @method('PATCH')
                @if($rental->status === 'pending')
                    <button name="status" value="approved">Setujui</button>
                    <input name="reject_reason" maxlength="255" placeholder="Alasan jika ditolak">
                    <button name="status" value="rejected" class="merah">Tolak</button>
                @else
                    <label>Tanggal kembali <input type="date" name="returned_at" value="{{ today()->toDateString() }}" max="{{ today()->toDateString() }}"></label>
                    <button name="status" value="done">Selesai</button>
                @endif
            </form>
            @endif
            @if(in_array($rental->status, ['done', 'rejected', 'cancelled']))
            <form method="POST" action="{{ route('admin.rentals.destroy', $rental) }}" onsubmit="return confirm('Hapus pesanan ini? Data tidak bisa dikembalikan.')" style="margin-top:12px">
                @csrf @method('DELETE')
                <button class="merah">Hapus pesanan</button>
            </form>
            @endif
        </div>
    @empty
        <p>Belum ada pesanan.</p>
    @endforelse
    <p id="pn-kosong" hidden>Tidak ada pesanan di kelompok ini.</p>
    </div>
</section>
<script>
(function () {
    function pilih(tab) {
        document.querySelectorAll('[data-panel]').forEach(p => p.hidden = p.dataset.panel !== tab);
        document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('aktif', b.dataset.tab === tab));
        sessionStorage.setItem('adminTab', tab);
    }
    function saring(status) {
        let jumlah = 0;
        document.querySelectorAll('[data-status]').forEach(k => {
            k.hidden = status !== 'semua' && k.dataset.status !== status;
            if (!k.hidden) jumlah++;
        });
        document.querySelectorAll('[data-saring]').forEach(b => b.classList.toggle('aktif', b.dataset.saring === status));
        document.getElementById('pn-kosong').hidden = jumlah > 0 || status === 'semua';
        sessionStorage.setItem('adminSaring', status);
    }
    document.querySelectorAll('[data-tab]').forEach(b => b.onclick = () => pilih(b.dataset.tab));
    document.querySelectorAll('[data-saring]').forEach(b => b.onclick = () => saring(b.dataset.saring));
    pilih(sessionStorage.getItem('adminTab') || 'pesanan');
    saring(sessionStorage.getItem('adminSaring') || 'semua');
})();
</script>
@endsection
