<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;

class MenuController extends Controller
{
    public function index()
    {
        $defaults = ['Makanan Utama', 'Mie', 'Minuman', 'Snack', 'Dessert'];
        foreach ($defaults as $nama) {
            if (Schema::hasColumn('kategori', 'nama_kategori')) {
                Kategori::firstOrCreate(['nama_kategori' => $nama]);
            }
        }

        $kategori = Kategori::with('menu')->get();
        $menuQuery = Menu::with('kategori');

        if (Schema::hasColumn('menu', 'is_active')) {
            $menuQuery->where('is_active', true);
        } elseif (Schema::hasColumn('menu', 'tersedia')) {
            $menuQuery->where('tersedia', true);
        }

        $menu = $menuQuery->get();

        return view('user.menu', compact('kategori', 'menu'));
    }

    public function show($id)
    {
        $query = Menu::with('kategori')->where('id', $id);
        if (Schema::hasColumn('menu', 'is_active')) {
            $query->where('is_active', true);
        } elseif (Schema::hasColumn('menu', 'tersedia')) {
            $query->where('tersedia', true);
        }
        $item = $query->firstOrFail();

        return view('user.additional', compact('item'));
    }
}
