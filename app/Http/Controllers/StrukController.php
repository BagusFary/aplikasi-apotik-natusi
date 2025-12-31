<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class StrukController extends Controller
{
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['details.obat' => function ($query) {
            $query->withTrashed();
        }])->findOrFail($id);


        return view('struk-print', compact('transaksi'));
    }
}
