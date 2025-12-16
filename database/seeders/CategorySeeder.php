<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // TEKNOLOGI
            ['name' => 'Komputer & Teknologi', 'slug' => 'tech', 'description' => 'Diskusi hardware, coding, smartphone, dan AI.'],
            ['name' => 'Games & E-Sports', 'slug' => 'gaming', 'description' => 'Dunia gaming console, PC, mobile, dan turnamen.'],
            
            // LIFESTYLE
            ['name' => 'Otomotif', 'slug' => 'automotive', 'description' => 'Modifikasi, tips perawatan motor & mobil.'],
            ['name' => 'Kuliner & Masakan', 'slug' => 'food', 'description' => 'Resep masakan, review tempat makan, dan jajanan.'],
            ['name' => 'Travel & Wisata', 'slug' => 'travel', 'description' => 'Rekomendasi liburan, hotel, dan tiket murah.'],
            ['name' => 'Fashion & Beauty', 'slug' => 'fashion', 'description' => 'Outfit of the day (OOTD), skincare, dan makeup.'],
            ['name' => 'Rumah & Properti', 'slug' => 'home', 'description' => 'Desain interior, pertukangan, dan jual beli rumah.'],

            // MINAT
            ['name' => 'Olahraga', 'slug' => 'sports', 'description' => 'Sepak bola, bulu tangkis, gym, dan lari.'],
            ['name' => 'Seni & Desain', 'slug' => 'art', 'description' => 'Desain grafis, fotografi, musik, dan ilustrasi.'],
            ['name' => 'Edukasi & Sekolah', 'slug' => 'education', 'description' => 'Tugas sekolah, skripsi, beasiswa, dan kampus.'],

            // UMUM
            ['name' => 'Bisnis & Keuangan', 'slug' => 'business', 'description' => 'Saham, crypto, peluang usaha, dan manajemen uang.'],
            ['name' => 'Berita & Politik', 'slug' => 'news', 'description' => 'Update berita nasional dan isu terkini.'],
            ['name' => 'Jual Beli (FJB)', 'slug' => 'marketplace', 'description' => 'Forum jual beli barang baru dan bekas.'],
            ['name' => 'Lounge (Santai)', 'slug' => 'lounge', 'description' => 'Obrolan bebas, kenalan, dan humor receh.'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']], 
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }
    }
}