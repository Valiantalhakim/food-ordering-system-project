<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $defaults = ['Makanan Utama', 'Mie', 'Minuman', 'Snack', 'Dessert'];
        foreach ($defaults as $nama) {
            if (Schema::hasColumn('kategori', 'nama_kategori')) {
                Kategori::firstOrCreate(['nama_kategori' => $nama]);
            }
        }

        $menus = Menu::with('kategori')->get();
        $kategori = Kategori::all();
        $edit = null;
        if ($request->has('edit')) {
            $edit = Menu::find($request->query('edit'));
        }

        return view('admin.menu', compact('menus', 'kategori', 'edit'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'foto_menu' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto_menu')) {
            $path = $request->file('foto_menu')->store('menu', 'public');
            $data['foto_menu'] = 'storage/'.$path;
        }

        Menu::create($data);
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'foto_menu' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto_menu')) {
            $path = $request->file('foto_menu')->store('menu', 'public');
            $data['foto_menu'] = 'storage/'.$path;
        } else {
            unset($data['foto_menu']);
        }

        $menu->update($data);
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil dihapus');
    }
}
