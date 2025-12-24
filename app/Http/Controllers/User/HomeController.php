<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $slides = [
            ['judul' => 'Kota Cirebon 1', 'deskripsi' => 'Panorama kota sebagai latar pesananmu.', 'gambar' => asset('images/slides/kota-cirebon1.jpg')],
            ['judul' => 'Kota Cirebon 2', 'deskripsi' => 'Nuansa kota yang hangat untuk menemani makan.', 'gambar' => asset('images/slides/kota-cirebon2.jpg')],
            ['judul' => 'Kota Cirebon 3', 'deskripsi' => 'Suasana malam yang pas untuk pesan cepat.', 'gambar' => asset('images/slides/kota-cirebon3.jpg')],
        ];

        return view('user.home', compact('slides'));
    }
}
