<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiskonController extends Controller
{
    public function hitung(Request $request)
    {
        $request->validate([
            'total_sebelum_diskon' => 'required|numeric|min:0',
            'discounts' => 'required|array',
            'discounts.*.diskon' => 'required|numeric|min:0|max:100'
        ]);

        $total = $request->input('total_sebelum_diskon');
        $discounts = $request->input('discounts');

        $totalAwal = $total;

        // hitung diskon bertingkat
        foreach ($discounts as $d) {
            $diskonPersen = $d['diskon'];
            $total = $total - ($total * ($diskonPersen / 100));
        }

        $totalDiskon = $totalAwal - $total;
        $totalSetelahDiskon = $total;

        return response()->json([
            'total_diskon' => round($totalDiskon),
            'total_harga_setelah_diskon' => round($totalSetelahDiskon)
        ]);
    }
}
