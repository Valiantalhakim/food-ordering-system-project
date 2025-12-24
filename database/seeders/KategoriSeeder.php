<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use Illuminate\Support\Facades\Schema;

class KategoriSeeder extends Seeder
{
    
    public function run(): void
    {
        $defaults = [
            'Makanan Utama',
            'Mie',
            'Minuman',
            'Snack',
            'Dessert',
        ];

       
        $field = Schema::hasColumn('kategori', 'nama_kategori') ? 'nama_kategori' : 'nama';

        foreach ($defaults as $nama) {
            Kategori::firstOrCreate([$field => $nama]);
        }
    }
}
