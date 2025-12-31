<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function checkStock()
    {
        $data = Obat::get();

        return response()->json([
            'data' => $data,
            'status' => 'success'
        ],200);
    }

    public function checkStockByID($id)
    {
        $data = Obat::findOrFail($id);

        return response()->json([
            'data' => $data,
            'status' => 'success'
        ], 200);
    }
}
