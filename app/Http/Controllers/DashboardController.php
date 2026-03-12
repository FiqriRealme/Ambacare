<?php

namespace App\Http\Controllers;

use App\Models\Obat; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik kartu
        $totalObat = Obat::count();
        $stokKritis = Obat::where('stok', '<', 10)->count();
        $obatExpired = 19; // Nilai dummy sesuai SS kamu

        // Data untuk tabel (ambil 5 terbaru saja)
        $recentObats = Obat::latest()->take(5)->get();

        return view('dashboard', compact('totalObat', 'stokKritis', 'obatExpired', 'recentObats'));
    }
}