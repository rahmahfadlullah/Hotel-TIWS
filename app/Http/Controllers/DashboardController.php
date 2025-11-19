<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\KategoriKamar;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalKamar'     => Kamar::count(),
            'totalKategori'  => KategoriKamar::count(),
        ]);
    }
}
