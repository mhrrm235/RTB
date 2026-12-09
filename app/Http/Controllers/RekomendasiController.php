<?php

namespace App\Http\Controllers;

use App\Services\SpkAhpSawService;

class RekomendasiController extends Controller
{
    public function index(SpkAhpSawService $spk)
    {
        $matrix = $spk->ambilMatriksTersimpan();
        $ahp = $spk->hitungAhp($matrix);
        $saw = $spk->hitungSaw();

        return view('pelanggan.rekomendasi', compact('ahp', 'saw'));
    }
}
