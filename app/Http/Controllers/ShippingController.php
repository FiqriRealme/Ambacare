<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipping;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::latest()->get();
        // Menghitung statistik ringkasan
        $stats = [
            'in_transit' => Shipping::where('status', 'ON DELIVERY')->count(),
            'delivered'  => Shipping::where('status', 'DELIVERED')->count(),
            'delayed'    => Shipping::where('status', 'DELAYED')->count(),
        ];

        return view('shipping.index', compact('shippings', 'stats'));
    }

    public function create()
    {
        return view('shipping.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tracking_id' => 'required|string|unique:shippings,tracking_id',
            'destination' => 'required|string|max:255',
            'status'      => 'required|string',
            'date'        => 'required|date',
        ]);

        try {
            Shipping::create($request->all());
            return redirect()->route('shipping.index')->with('success', 'Pengiriman baru berhasil dijadwalkan!');
        } catch (\Exception $e) {
            Log::error("Gagal simpan shipping: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal membuat pengiriman baru.');
        }
    }
}