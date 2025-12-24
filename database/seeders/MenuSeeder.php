<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::firstOrCreate(
            ['slug' => 'khas-cirebon'],
            ['nama' => 'Khas Cirebon']
        );

        Menu::updateOrCreate(
            ['slug' => 'empal-gentong'],
            [
                'kategori_id' => $kategori->id,
                'nama' => 'Empal Gentong',
                'deskripsi' => 'Santan ditambah dengan bumbu rempah ikonik Cirebon dengan perpaduan daging sapi.',
                'harga' => 35000,
                'gambar' => 'images/menu/empal-gentong.svg',
                'tersedia' => true,
            ]
        );
    }
}
