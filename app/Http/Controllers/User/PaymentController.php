<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cust;

class PaymentController extends Controller
{
    public function show($id)
    {
        $cust = Cust::findOrFail($id);
        return view('user.pembayaran', compact('cust'));
    }
}
