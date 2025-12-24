<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cust;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['details'])->orderByDesc('created_at')->get();
        $custs = Cust::orderByDesc('created_at')->get();
        return view('admin.pesanan', compact('pesanan', 'custs'));
    }
}
