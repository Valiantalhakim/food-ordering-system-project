<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cust extends Model
{
    use HasFactory;

    protected $table = 'cust';

    protected $fillable = [
        'nama',
        'no_hp',
        'tipe_pesanan',
        'no_meja',
        'jenis_pembayaran',
        'subtotal',
        'pajak',
        'total',
    ];
}
