@extends('layouts.app')
@section('title', 'Pesanan Saya')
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
.pn-hero{background:radial-gradient(circle at 80% 20%,#8e1524,#1b0a0d 70%);color:#fffaf0;text-align:center;padding:56px 20px 80px;border-radius:0 0 50% 50%/0 0 40px 40px}
.pn-hero h1{font:700 clamp(36px,6vw,56px) 'Playfair Display',serif;margin:0;color:#e5b95c}
.pn-hero a{display:inline-block;margin-top:14px;color:#fffaf0;border:1px solid #e5b95c;border-radius:99px;padding:9px 20px;text-decoration:none}
.pn{margin-top:-48px;position:relative}
.pn .pn-card{border:0;border-top:5px solid #e5b95c;border-radius:22px;padding:24px;margin-bottom:22px;box-shadow:0 18px 40px rgba(80,13,32,.14);transition:transform .25s,box-shadow .25s;animation:pn-naik .6s ease both}
.pn .pn-card:hover{transform:translateY(-6px);box-shadow:0 26px 50px rgba(80,13,32,.24)}
.pn-foto{float:right;width:96px;height:128px;object-fit:cover;border-radius:60px 60px 12px 12px;border:2px solid #e5b95c;margin:0 0 12px 12px}
.pn-alur{display:flex;gap:6px;margin:18px 0;clear:both}
.pn-alur span{flex:1;text-align:center;font-size:12px;font-weight:700;color:#a8978c;border-top:5px solid #eee2d6;border-radius:4px;padding-top:7px}
.pn-alur span.lewat{color:#8e1524;border-color:#8e1524}
@keyframes pn-naik{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
@media(prefers-reduced-motion:reduce){.pn .pn-card{animation:none;transition:none}}
.bintang{display:flex;flex-direction:row-reverse;justify-content:flex-end;margin-bottom:8px}
.bintang input{position:absolute;opacity:0}
.bintang label{font-size:34px;color:#ddd1c4;cursor:pointer;padding-right:4px}
.bintang input:checked~label,.bintang label:hover,.bintang label:hover~label{color:#e5a82e}
.bintang input:focus-visible+label{outline:2px solid #8e1524}
</style>
<div class="pn-hero">
    <h1>Pesanan saya</h1>
    <a href="{{ route('profile.edit') }}">Ubah profil saya</a>
</div>
<section class="pn" style="max-width:700px">
    @foreach($errors->all() as $error)<p style="color:#b00020">{{ $error }}</p>@endforeach
    @if(session('sukses'))<p style="color:green">{{ session('sukses') }}</p>@endif
    @forelse($rentals as $rental)
        <div class="pn-card">
            @php($foto = $rental->items->first()?->product?->image)
            @if($foto) <img class="pn-foto" src="{{ asset('storage/'.$foto) }}" alt=""> @endif
            <b>{{ $rental->rental_code }}</b> <span class="pn-badge {{ $rental->status }}">{{ ['pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','done'=>'Selesai','cancelled'=>'Dibatalkan'][$rental->status] ?? $rental->status }}</span>
            @if($rental->notif) <span class="pn-badge" style="background:#d62839;color:#fff">Baru</span> @endif
            @foreach($rental->items as $item)<p>{{ $item->product->name }}, ukuran {{ $item->size?->size_label }}</p>@endforeach
            <p>{{ $rental->start_date->format('d-m-Y') }} sampai {{ $rental->end_date->format('d-m-Y') }}</p>
            <p>Total: Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
            @if($rental->status === 'rejected' && $rental->reject_reason)<p style="color:#b00020"><b>Alasan ditolak:</b> {{ $rental->reject_reason }}</p>@endif
            @if(in_array($rental->status, ['pending', 'approved', 'done']))
                @php($tahap = ['pending' => 1, 'approved' => 2, 'done' => 3][$rental->status])
                <div class="pn-alur">
                    @foreach(['Dipesan', 'Disetujui', 'Selesai'] as $i => $nama)
                        <span class="{{ $i < $tahap ? 'lewat' : '' }}">{{ $nama }}</span>
                    @endforeach
                </div>
            @endif
            @if($rental->status === 'done')
                <form method="POST" action="{{ route('rentals.review', $rental) }}" style="margin:12px 0">
                    @csrf @method('PATCH')
                    <div class="bintang">
                        @for($n = 5; $n >= 1; $n--)
                            <input type="radio" id="b{{ $rental->id }}-{{ $n }}" name="rating" value="{{ $n }}" @checked($rental->rating == $n) required>
                            <label for="b{{ $rental->id }}-{{ $n }}" title="{{ $n }} bintang">★</label>
                        @endfor
                    </div>
                    <textarea name="review" maxlength="255" rows="2" placeholder="Ceritakan pengalamanmu" style="width:100%;margin-bottom:8px">{{ $rental->review }}</textarea>
                    <button class="button">{{ $rental->rating ? 'Ubah ulasan' : 'Kirim ulasan' }}</button>
                </form>
            @endif
            @if($rental->late_fee > 0)<p style="color:#b00020">Denda terlambat: Rp {{ number_format($rental->late_fee, 0, ',', '.') }} (bayar ke admin)</p>@endif
            @if($rental->payment_proof)<p><a href="{{ route('payment.show', $rental) }}" target="_blank">Lihat bukti transfer</a></p>@endif
            @if(in_array($rental->status, ['approved', 'done']))<p><a class="button" href="{{ route('rentals.cetak', $rental) }}" target="_blank">Cetak bukti sewa</a></p>@endif
            @if($rental->status === 'pending' && !$rental->payment_proof)
                <form method="POST" action="{{ route('rentals.cancel', $rental) }}" onsubmit="return confirm('Batalkan pesanan ini?')" style="margin-bottom:10px">
                    @csrf @method('PATCH')
                    <button style="color:#b00020;cursor:pointer">Batalkan pesanan</button>
                </form>
            @endif
            @if($rental->status === 'pending')
                <div style="background:#fff8ec;border:1px solid #ecd9ad;border-radius:12px;padding:14px;margin-bottom:12px">
                    @if($rental->payment_proof)
                        <b>Bukti sudah terkirim.</b> Tunggu admin memeriksanya.
                    @else
                        <b>Cara bayar</b><br>
                        Transfer <b>Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</b> ke <b>DANA 085269865318</b> a.n. MISBAHUN NURA.<br>
                        Batas bayar: <b>{{ $rental->created_at->addDay()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</b>.<br>
                        Setelah transfer, kirim foto buktinya di bawah ini.
                    @endif
                </div>
                <form method="POST" action="{{ route('payment.upload', $rental) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="bukti" accept="image/*" required>
                    <button class="button">Kirim bukti</button>
                </form>
            @endif
        </div>
    @empty
        <p>Belum ada pesanan.</p>
    @endforelse
</section>
@endsection
