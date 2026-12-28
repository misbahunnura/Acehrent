<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bukti Sewa {{ $rental->rental_code }}</title>
<style>
*{box-sizing:border-box;margin:0;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{font-family:'Segoe UI',sans-serif;background:#f5e8dd;color:#38241f;padding:28px 14px}
.struk{max-width:460px;margin:auto;background:#fffaf0;border-radius:24px;overflow:hidden;box-shadow:0 20px 50px rgba(80,13,32,.2)}
.kepala{background:radial-gradient(circle at 80% 10%,#8e1524,#1b0a0d 75%);color:#fffaf0;text-align:center;padding:28px 20px 22px}
h1{font:700 34px Georgia,serif;color:#e5b95c}
.kepala p{font-size:13px;opacity:.85}
.songket{height:14px;background:linear-gradient(135deg,#e5b95c 25%,transparent 25%) 0 0/14px 14px,linear-gradient(225deg,#e5b95c 25%,#1b0a0d 25%) 0 0/14px 14px}
.isi{padding:22px 28px}
.kode{text-align:center;border:1px dashed #c99a45;border-radius:14px;padding:12px}
.kode b{display:block;font:700 24px monospace;letter-spacing:2px;color:#500d20}
.status{display:inline-block;margin-top:8px;padding:4px 16px;border-radius:99px;background:#e3f4e7;color:#1d6b35;font-size:13px;font-weight:700}
small{display:block;color:#98796a;font-size:12px}
.baris{display:flex;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid #eee2d6}
.baris>span{color:#98796a}
.baris>div{text-align:right;font-weight:600}
.sobek{border-top:2px dashed #d9c3a5;position:relative;margin:0 14px}
.sobek::before,.sobek::after{content:"";position:absolute;top:-13px;width:24px;height:24px;border-radius:50%;background:#f5e8dd}
.sobek::before{left:-26px}
.sobek::after{right:-26px}
.total{text-align:center;padding:20px}
.total b{display:block;font:700 34px Georgia,serif;color:#8e1524}
.pesan{text-align:center;font-size:13px;color:#98796a;padding:0 24px 22px}
.tombol{display:flex;justify-content:center;gap:10px;margin-top:20px}
.tombol a,.tombol button{padding:12px 24px;border-radius:99px;border:1px solid #500d20;font:700 14px 'Segoe UI',sans-serif;text-decoration:none;cursor:pointer;background:#500d20;color:#fff}
.tombol a{background:none;color:#500d20}
@media print{@page{margin:10mm}body{background:#fff;padding:0}.struk{box-shadow:none;border:1px solid #e5b95c}.sobek::before,.sobek::after{background:#fff}.tombol{display:none}}
</style>
</head>
<body>
<div class="struk">
    <div class="kepala">
        <h1>✧ AcehRent</h1>
        <p>Bukti Sewa Busana Adat Aceh</p>
    </div>
    <div class="songket"></div>
    <div class="isi">
        <div class="kode">
            <small>Kode pesanan</small>
            <b>{{ $rental->rental_code }}</b>
            <span class="status">✓ {{ $rental->status === 'done' ? 'Selesai' : 'Disetujui' }}</span>
        </div>
        <div class="baris"><span>Penyewa</span><div>{{ $rental->user?->name }}</div></div>
        <div class="baris"><span>Busana</span><div>@foreach($rental->items as $item){{ $item->product->name }}<small>Ukuran {{ $item->size?->size_label }}</small>@endforeach</div></div>
        <div class="baris"><span>Mulai sewa</span><div>{{ $rental->start_date->format('d-m-Y') }}</div></div>
        <div class="baris"><span>Selesai sewa</span><div>{{ $rental->end_date->format('d-m-Y') }}</div></div>
        @if($rental->late_fee > 0)
            <div class="baris"><span>Denda terlambat</span><div>Rp {{ number_format($rental->late_fee, 0, ',', '.') }}</div></div>
        @endif
    </div>
    <div class="sobek"></div>
    <div class="total">
        <small>Total sewa</small>
        <b>Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</b>
    </div>
    <p class="pesan">Tunjukkan struk ini saat mengambil busana.<br>Terima kasih sudah melestarikan budaya Aceh.</p>
</div>
<div class="tombol">
    <a href="{{ auth()->user()?->is_admin ? route('admin') : route('rentals.index') }}">Kembali</a>
    <button onclick="window.print()">Cetak / Simpan PDF</button>
</div>
</body>
</html>
