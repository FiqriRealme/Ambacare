<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use Illuminate\Support\Facades\Log;

class ObatController extends Controller
{

    /**
     * 1. HALAMAN INVENTORY (LIST OBAT)
     */
    public function inventory(Request $request)
    {
        $query = Obat::latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_obat', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_obat', 'like', '%' . $request->search . '%');
            });
        }

        $obats = $query->get();

        return view('inventory.index', compact('obats'));
    }


    /**
     * 2. API LIST OBAT
     */
    public function index(Request $request)
    {
        $query = Obat::latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_obat', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_obat', 'like', '%' . $request->search . '%');
            });
        }

        $obats = $query->get();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'count' => $obats->count(),
                'data' => $obats
            ]);
        }

        return view('inventory.index', compact('obats'));
    }


    /**
     * 3. FORM TAMBAH OBAT
     */
    public function create()
    {
        return view('obat.create');
    }


    /**
     * 4. SIMPAN OBAT BARU
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'kode_obat' => 'required|string|max:50|unique:obats,kode_obat',
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'tgl_kadaluarsa' => 'required|date'
        ],[
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'tgl_kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.'
        ]);


        try {

            $obat = Obat::create([
                'kode_obat' => $validated['kode_obat'],
                'nama_obat' => strip_tags($validated['nama_obat']),
                'kategori' => $validated['kategori'],
                'stok' => $validated['stok'],
                'tgl_kadaluarsa' => $validated['tgl_kadaluarsa']
            ]);

            if ($request->wantsJson()) {
                return response()->json($obat,201);
            }

            return redirect()->route('inventory')
                ->with('success','✨ Obat '.$obat->nama_obat.' berhasil ditambahkan!');

        } catch (\Exception $e) {

            Log::error('Error simpan obat: '.$e->getMessage());

            return redirect()
                ->route('obat.create')
                ->withInput()
                ->with('error','Gagal menyimpan data obat.');
        }
    }


    /**
     * 5. FORM EDIT OBAT
     */
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat.edit', compact('obat'));
    }


    /**
     * 6. UPDATE OBAT
     */
    public function update(Request $request, $id)
    {

        $obat = Obat::findOrFail($id);

        $validated = $request->validate([
            'kode_obat' => 'required|string|max:50|unique:obats,kode_obat,' . $obat->id,
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'tgl_kadaluarsa' => 'required|date'
        ]);

        try {

            $obat->update([
                'kode_obat' => $validated['kode_obat'],
                'nama_obat' => strip_tags($validated['nama_obat']),
                'kategori' => $validated['kategori'],
                'stok' => $validated['stok'],
                'tgl_kadaluarsa' => $validated['tgl_kadaluarsa']
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Data berhasil diperbarui',
                    'data' => $obat
                ]);
            }

            return redirect()->route('inventory')
                ->with('success','✅ Data '.$obat->nama_obat.' berhasil diperbarui!');

        } catch (\Exception $e) {

            Log::error('Error update obat: '.$e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error','Gagal memperbarui data.');
        }
    }


    /**
     * 7. HAPUS OBAT
     */
    public function destroy($id)
    {

        try {

            $obat = Obat::findOrFail($id);
            $nama = $obat->nama_obat;

            $obat->delete();

            return redirect()->route('inventory')
                ->with('success','🗑️ '.$nama.' berhasil dihapus.');

        } catch (\Exception $e) {

            Log::error('Error hapus obat: '.$e->getMessage());

            return redirect()
                ->back()
                ->with('error','Gagal menghapus data.');
        }
    }


    /**
     * 8. UPDATE STOK API
     */
    public function updateStok(Request $request, $id)
    {

        $obat = Obat::find($id);

        if(!$obat){
            return response()->json([
                'message' => 'Obat tidak ditemukan'
            ],404);
        }

        $request->validate([
            'jumlah_masuk' => 'required|integer'
        ]);

        $obat->stok += $request->jumlah_masuk;
        $obat->save();

        return response()->json([
            'message' => 'Stok berhasil diperbarui',
            'stok_sekarang' => $obat->stok
        ]);
    }

}