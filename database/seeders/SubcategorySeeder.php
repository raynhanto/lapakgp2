<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'preloved' => ['Elektronik', 'Perabot & Furnitur', 'Fashion & Aksesoris', 'Mainan Anak', 'Buku & Alat Tulis', 'Olahraga', 'Kendaraan', 'Lainnya'],
            'jualan'   => ['Makanan & Jajan', 'Minuman', 'Sembako', 'Kerajinan Tangan', 'Fashion Baru', 'Skincare & Herbal', 'Produk Bayi', 'Lainnya'],
            'jasa'     => ['Les & Bimbel', 'Servis & Perbaikan', 'Antar Jemput', 'Titip Beli', 'Laundry', 'Catering', 'Jahit & Obras', 'Lainnya'],
        ];

        foreach ($data as $category => $names) {
            foreach ($names as $i => $name) {
                $slug = Str::slug($name);
                $exists = DB::table('subcategories')
                    ->where('category', $category)
                    ->where('slug', $slug)
                    ->exists();
                if (!$exists) {
                    DB::table('subcategories')->insert([
                        'category'   => $category,
                        'name'       => $name,
                        'slug'       => $slug,
                        'sort_order' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
