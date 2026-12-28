<div align="center">

# 👘 AcehRent

**Sewa busana adat Aceh secara online**

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)

[**Lihat Website →**](https://acehrent.free.je)

</div>

---

## 📖 Tentang

AcehRent adalah aplikasi web untuk menyewa busana pengantin dan adat Aceh. Penyewa bisa memilih busana, menentukan tanggal dan ukuran, lalu mengirim bukti transfer. Admin mengelola produk, stok, dan pesanan.

## ✨ Fitur

### Penyewa
- 🔎 Koleksi dengan pencarian, filter daerah dan ukuran, serta urutan harga
- 📅 Pemesanan per tanggal dan ukuran, dengan cek stok agar jadwal tidak bentrok
- 💳 Unggah bukti transfer
- 🔔 Notifikasi perubahan status pesanan
- 🧾 Cetak bukti sewa
- ⭐ Rating dan ulasan setelah sewa selesai
- 🎯 **Temukan**: rekomendasi busana berdasarkan daerah dan anggaran
- 🪞 **Kamar Pas**: coba tempel foto wajah pada busana, foto tidak dikirim ke server
- 📚 **Cerita di Balik Busana**: makna busana adat Aceh

### Admin
- ➕ Tambah, ubah, sembunyikan, dan hapus produk
- 📦 Atur stok per ukuran
- ✅ Setujui, tolak (dengan alasan), atau selesaikan pesanan
- ⏰ Denda keterlambatan dihitung otomatis

## 🔄 Alur Penyewaan

```mermaid
flowchart LR
    A[Pilih busana] --> B[Pesan tanggal dan ukuran]
    B --> C[Transfer dan unggah bukti]
    C --> D{Diperiksa admin}
    D -->|Disetujui| E[Busana disewa]
    D -->|Ditolak| F[Pesanan ditolak]
    E --> G[Selesai dan beri ulasan]
```

## 🚀 Instalasi Lokal

**Kebutuhan:** PHP 8.2+, Composer, dan MySQL (XAMPP).

1. Salin proyek

   ```bash
   git clone https://github.com/misbahunnura/Acehrent.git
   cd Acehrent
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

2. Buat database `acehrent` di phpMyAdmin, lalu sesuaikan `.env`

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=acehrent
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Siapkan tabel, data contoh, dan folder gambar

   ```bash
   php artisan migrate
   php artisan db:seed --class=AcehRentSeeder
   php artisan storage:link
   php artisan serve
   ```

4. Buka http://127.0.0.1:8000

**Membuat akun admin:** daftar lewat halaman `/daftar`, lalu di phpMyAdmin ubah kolom `is_admin` akun tersebut menjadi `1`. Halaman admin ada di `/admin`.

## 🗂️ Struktur Database

```mermaid
erDiagram
    users ||--o{ rentals : membuat
    rentals ||--o{ rental_items : berisi
    categories ||--o{ products : mengelompokkan
    products ||--o{ product_sizes : memiliki
    products ||--o{ rental_items : disewa
    product_sizes |o--o{ rental_items : dipilih
```

## 👩‍💻 Pengembang

**Misbahun Nura** · [@misbahunnura](https://github.com/misbahunnura)
