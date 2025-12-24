<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cust;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:191',
            'no_hp' => 'required|string|max:50',
            'tipe_pesanan' => 'required|in:dine_in,take_away',
            'no_meja' => 'nullable|string|max:50',
            'jenis_pembayaran' => 'required|in:qris,cash',
            'subtotal' => 'required|numeric',
            'pajak' => 'required|numeric',
            'total' => 'required|numeric',
            'items' => 'required|string',
        ]);

        $items = json_decode($data['items'], true);
        if (!is_array($items) || empty($items)) {
            return back()->withErrors(['items' => 'Item pesanan tidak ditemukan.'])->withInput();
        }

        $cust = DB::transaction(function () use ($data, $items) {
            $cust = Cust::create($data);

            $pesanan = Pesanan::create([
                'nomor_pesanan' => 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'tipe_pesanan' => $data['tipe_pesanan'],
                'nama_pembeli' => $data['nama'],
                'no_handphone' => $data['no_hp'],
                'no_meja' => $data['no_meja'] ?? null,
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'total_harga' => $data['total'],
                'status' => 'selesai',
            ]);

            foreach ($items as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $item['menu_id'] ?? null,
                    'nama_menu' => $item['nama_menu'] ?? '',
                    'harga_satuan' => $item['harga_satuan'] ?? 0,
                    'jumlah' => $item['jumlah'] ?? 0,
                    'catatan' => $item['catatan'] ?? null,
                    'subtotal' => $item['subtotal'] ?? 0,
                ]);
            }

            return $cust;
        });

        return redirect()->route('pesanan.detail', ['id' => $cust->id]);
    }

    public function detail($id)
    {
        $cust = Cust::findOrFail($id);
        return view('user.detail_pesanan', compact('cust'));
    }
}
