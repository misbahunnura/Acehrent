@if(auth()->check() && !auth()->user()->is_admin)
<div id="ar-notif" style="position:fixed;top:16px;right:16px;left:16px;max-width:360px;margin-left:auto;z-index:999;display:flex;flex-direction:column;gap:10px"></div>
<script>
(function () {
    const teks = {approved: 'disetujui ✅', rejected: 'ditolak ❌', done: 'selesai 🎉'};
    const sudah = new Set();
    let audio;

    // browser baru mengizinkan suara dan notifikasi setelah halaman diklik
    document.addEventListener('click', function () {
        audio = audio || new (window.AudioContext || window.webkitAudioContext)();
        audio.resume();
        if (window.Notification && Notification.permission === 'default') Notification.requestPermission();
    });

    function bunyi() {
        if (!audio) return;
        [880, 1320].forEach(function (nada, i) {
            const o = audio.createOscillator(), g = audio.createGain();
            const t = audio.currentTime + i * 0.18;
            o.frequency.value = nada;
            g.gain.setValueAtTime(0.25, t);
            g.gain.exponentialRampToValueAtTime(0.001, t + 0.35);
            o.connect(g).connect(audio.destination);
            o.start(t);
            o.stop(t + 0.35);
        });
    }

    function tampil(p) {
        const pesan = 'Pesanan ' + p.rental_code + ' ' + (teks[p.status] || 'diperbarui');
        const a = document.createElement('a');
        a.href = "{{ route('rentals.index') }}";
        a.textContent = '🔔 ' + pesan + '. Ketuk untuk melihat.';
        a.style.cssText = 'background:#fff;color:#38241f;border-left:5px solid #8e1524;border-radius:14px;padding:16px;box-shadow:0 10px 30px rgba(0,0,0,.25);text-decoration:none;font-weight:700';
        document.getElementById('ar-notif').appendChild(a);
        setTimeout(() => a.remove(), 10000);
        if (window.Notification && Notification.permission === 'granted') new Notification('AcehRent', {body: pesan});
        bunyi();
    }

    async function cek() {
        try {
            const r = await fetch("{{ route('notif') }}", {headers: {Accept: 'application/json'}});
            if (!r.ok) return;
            (await r.json()).forEach(function (p) {
                const kunci = p.id + p.status;
                if (!sudah.has(kunci)) { sudah.add(kunci); tampil(p); }
            });
        } catch (e) {}
    }

    setTimeout(cek, 1500);
    setInterval(cek, 8000);
})();
</script>
@endif
