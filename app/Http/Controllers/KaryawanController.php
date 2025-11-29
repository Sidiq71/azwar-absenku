<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::where('role', 'user')->with('bidang')->latest()->paginate(10);
        return view('admin.karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        $bidang = Bidang::all();
        return view('admin.karyawan.create', compact('bidang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:karyawan',
            'nip' => 'required|string|max:50|unique:karyawan',
            'jabatan' => 'required|string|max:100',
            'password' => 'required|min:6|confirmed',
            'bidang_id' => 'required|exists:bidang,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $path = $file->store('karyawan', 'public');
            $validated['foto'] = $path;
        }

        $validated['role'] = 'user';
        $validated['password'] = Hash::make($validated['password']);

        Karyawan::create($validated);
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit(Karyawan $karyawan)
    {
        $bidang = Bidang::all();
        return view('admin.karyawan.edit', compact('karyawan', 'bidang'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:karyawan,email,' . $karyawan->id,
            'nip' => 'required|string|max:50|unique:karyawan,nip,' . $karyawan->id,
            'jabatan' => 'required|string|max:100',
            'bidang_id' => 'required|exists:bidang,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($karyawan->foto) {
                \Storage::disk('public')->delete($karyawan->foto);
            }
            $file = $request->file('foto');
            $path = $file->store('karyawan', 'public');
            $validated['foto'] = $path;
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $karyawan->update($validated);
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->foto) {
            \Storage::disk('public')->delete($karyawan->foto);
        }
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus');
    }
}
