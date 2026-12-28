<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AcehRentSeeder extends Seeder
{
    public function run(): void
    {
        // daerah/kategori => [nama produk => harga sewa per hari]
        $data = [
            'Aceh Tamiang' => ['Baju Pengantin Tamiang' => 250000],
            'Aneuk Jamee'  => ['Baju Pengantin Aneuk Jamee' => 225000],
            'Gayo'         => ['Kerawang Gayo Wanita' => 175000, 'Kerawang Gayo Pria' => 150000],
            'Aksesoris'    => ['Perhiasan Kepala Pengantin' => 75000],
        ];

        foreach ($data as $namaKategori => $produk) {
            $kategori = Category::firstOrCreate(
                ['slug' => Str::slug($namaKategori)],
                ['name' => $namaKategori]
            );

            foreach ($produk as $nama => $harga) {
                $item = Product::firstOrCreate(
                    ['slug' => Str::slug($nama)],
                    ['category_id' => $kategori->id, 'name' => $nama, 'daily_price' => $harga, 'stock' => 3]
                );

                // ukuran dan stok tiap ukuran
                $ukuran = $namaKategori === 'Aksesoris' ? ['All size' => 3] : ['S' => 1, 'M' => 1, 'L' => 1];
                foreach ($ukuran as $label => $stok) {
                    $item->sizes()->firstOrCreate(['size_label' => $label], ['stock' => $stok]);
                }
            }
        }
    }
}
