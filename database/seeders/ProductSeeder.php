<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Cleanup unwanted legacy data
        DB::table('products')->whereIn('nama_produk', ['Sepatu Sneakers', 'Tas Ransel', 'Jaket Denim'])->delete();

        // Kategori Seeder (Optional but good for completeness)
        $kategoriIds = [];
        $categories = ['Makanan', 'Minuman', 'Pakaian', 'Perlengkapan Ibadah', 'Lain-lain'];
        foreach($categories as $cat) {
            $id = DB::table('kategori')->insertGetId([
                'nama_kategori' => $cat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $kategoriIds[$cat] = $id;
        }

        $products = [
            [
                'nama_produk' => 'Kurma Ajwa (Nabi)',
                'deskripsi_produk' => 'Kurma Ajwa atau Kurma Nabi asli Madinah. Memiliki tekstur lembut dan rasa manis yang pas. Sangat dianjurkan untuk dikonsumsi setiap pagi.',
                'image_keyword' => 'dates fruit'
            ],
            [
                'nama_produk' => 'Air Zam-Zam 5 Liter',
                'deskripsi_produk' => 'Air Zam-Zam asli kemasan galon 5 liter dari Tanah Suci. Dijamin keaslian dan kemurniannya.',
                'image_keyword' => 'water bottle'
            ],
            [
                'nama_produk' => 'Kacang Arab',
                'deskripsi_produk' => 'Kacang Arab panggang yang gurih dan renyah. Camilan sehat yang kaya protein.',
                'image_keyword' => 'chickpeas'
            ],
            [
                'nama_produk' => 'Kismis Kuning',
                'deskripsi_produk' => 'Kismis kuning pilihan dengan rasa manis asam segar. Cocok untuk campuran kue atau dimakan langsung.',
                'image_keyword' => 'raisins'
            ],
            [
                'nama_produk' => 'Coklat Kerikil',
                'deskripsi_produk' => 'Coklat unik berbentuk seperti batu kerikil dengan warna-warni menarik. Rasa susu yang lezat.',
                'image_keyword' => 'chocolate stones'
            ],
            [
                'nama_produk' => 'Sajadah Turki',
                'deskripsi_produk' => 'Sajadah import Turki dengan motif mewah dan bahan beludru yang lembut. Tersedia berbagai pilihan warna.',
                'image_keyword' => 'prayer rug'
            ],
            [
                'nama_produk' => 'Peci Rajut',
                'deskripsi_produk' => 'Peci rajut nyaman dipakai, elastis dan menyerap keringat. Cocok untuk ibadah sehari-hari.',
                'image_keyword' => 'kufi cap'
            ],
            [
                'nama_produk' => 'Parfum Non Alkohol',
                'deskripsi_produk' => 'Minyak wangi khas Timur Tengah tanpa alkohol. Wangi tahan lama dan lembut.',
                'image_keyword' => 'perfume bottle'
            ]
        ];

        // Ensure storage directory exists
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists('products')) {
            \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('products');
        }

        foreach ($products as $item) {
            // Check if product exists to avoid duplicates
            if (DB::table('products')->where('nama_produk', $item['nama_produk'])->exists()) {
                continue;
            }

            // Generate a simple placeholder using a service
            // Note: In a real app we might download actual images.
            // For stability, we will use a text-based placeholder service that is reliable.
            $filename = 'products/' . \Illuminate\Support\Str::slug($item['nama_produk']) . '.jpg';
            
            // Try to download image, if fails use no image
            try {
                // Using placehold.co which is very reliable
                $imageUrl = "https://placehold.co/600x400/EEE/31343C.jpg?text=" . urlencode($item['nama_produk']);
                $imageContent = @file_get_contents($imageUrl);
                
                if ($imageContent) {
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageContent);
                } else {
                    $filename = null;
                }
            } catch (\Exception $e) {
                $filename = null;
            }

            DB::table('products')->insert([
                'nama_produk' => $item['nama_produk'],
                'deskripsi_produk' => $item['deskripsi_produk'],
                'gambar' => $filename,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}