<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidang = Bidang::latest()->paginate(10);
        return view('admin.bidang.index', compact('bidang'));
    }

    public function create()
    {
        return view('admin.bidang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidang',
        ]);

        Bidang::create($validated);
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan');
    }

    public function edit(Bidang $bidang)
    {
        return view('admin.bidang.edit', compact('bidang'));
    }

    public function update(Request $request, Bidang $bidang)
    {
        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidang,nama_bidang,' . $bidang->id,
        ]);

        $bidang->update($validated);
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui');
    }

    public function destroy(Bidang $bidang)
    {
        // Cek apakah ada karyawan di bidang ini
        if ($bidang->karyawan()->count() > 0) {
            return redirect()->route('bidang.index')->with('error', 'Tidak dapat menghapus bidang karena masih ada ' . $bidang->karyawan()->count() . ' karyawan. Pindahkan atau hapus karyawan terlebih dahulu.');
        }
        
        $bidang->delete();
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus');
    }
}
