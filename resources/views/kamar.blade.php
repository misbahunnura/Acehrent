@extends('layouts.app')
@section('title', 'Kamar Pas')
@section('content')
<style>
.kp{max-width:420px;margin:auto;padding:24px 16px;display:grid;gap:12px;text-align:center}
.kp canvas{width:100%;background:#f5e8dd;border-radius:200px 200px 18px 18px;border:2px solid #e5b95c;touch-action:none;cursor:move}
.kp select,.kp input{width:100%;font:inherit}
</style>
<section class="page-intro"><h1>Kamar Pas</h1><p>Fotomu tetap di perangkatmu, tidak dikirim ke server.</p></section>
<div class="kp">
    <label>Pilih busana
        <select id="pilih"><option value="">-- pilih --</option>@foreach($produk as $p)<option value="{{ asset('storage/'.$p->image) }}">{{ $p->name }}</option>@endforeach</select>
    </label>
    <label>Foto wajahmu<input type="file" id="wajah" accept="image/*"></label>
    <canvas id="kanvas" width="600" height="800" aria-label="Pratinjau busana dan wajah"></canvas>
    <label>Ukuran wajah<input type="range" id="besar" min="60" max="360" value="160"></label>
    <button type="button" class="button" id="simpan">Simpan gambar</button>
</div>
<script>
(function () {
    const kanvas = document.getElementById('kanvas'), c = kanvas.getContext('2d');
    const busana = new Image(), muka = new Image();
    let x = 300, y = 160, geser = null;

    function gambar() {
        c.clearRect(0, 0, 600, 800);
        if (busana.width) {
            const s = Math.min(600 / busana.width, 800 / busana.height);
            c.drawImage(busana, (600 - busana.width * s) / 2, (800 - busana.height * s) / 2, busana.width * s, busana.height * s);
        }
        if (muka.width) {
            const w = +document.getElementById('besar').value, h = w * 1.3;
            const s = Math.max(w / muka.width, h / muka.height);
            c.save();
            c.beginPath();
            c.ellipse(x, y, w / 2, h / 2, 0, 0, Math.PI * 2);
            c.clip();
            c.drawImage(muka, x - muka.width * s / 2, y - muka.height * s / 2, muka.width * s, muka.height * s);
            c.restore();
        }
    }

    busana.onload = muka.onload = gambar;
    document.getElementById('pilih').onchange = e => { if (e.target.value) busana.src = e.target.value; };
    document.getElementById('wajah').onchange = e => { if (e.target.files[0]) muka.src = URL.createObjectURL(e.target.files[0]); };
    document.getElementById('besar').oninput = gambar;

    const titik = e => {
        const r = kanvas.getBoundingClientRect();
        return [(e.clientX - r.left) * 600 / r.width, (e.clientY - r.top) * 800 / r.height];
    };
    kanvas.onpointerdown = e => { const [a, b] = titik(e); geser = [a - x, b - y]; kanvas.setPointerCapture(e.pointerId); };
    kanvas.onpointermove = e => { if (!geser) return; const [a, b] = titik(e); x = a - geser[0]; y = b - geser[1]; gambar(); };
    kanvas.onpointerup = kanvas.onpointercancel = () => geser = null;

    document.getElementById('simpan').onclick = () => {
        const a = document.createElement('a');
        a.download = 'kamar-pas.png';
        a.href = kanvas.toDataURL('image/png');
        a.click();
    };
})();
</script>
@endsection
