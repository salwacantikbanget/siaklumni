<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    // LIHAT
    public function index()
    {
        $data = Perusahaan::orderBy('nama')->get();

        return view('admin.perusahaan.index', compact('data'));
    }

    // TAMBAH (form)
    public function create()
    {
        return view('admin.perusahaan.create');
    }

    // TAMBAH (simpan)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'alamat'          => 'nullable|string',
            'nama_pimpinan'   => 'required|string|max:255',
            'kontak_pimpinan' => 'required|string|max:255',
            'provinsi' => 'nullable|string|max:100',
            'kota'     => 'nullable|string|max:100',           
        ]);

        Perusahaan::create($data);

        return redirect()->route('admin.perusahaan.index')
            ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    // UBAH (form)
    public function edit(Perusahaan $perusahaan)
    {
        return view('admin.perusahaan.edit', ['item' => $perusahaan]);
    }

    // UBAH (simpan)
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'alamat'          => 'nullable|string',
            'nama_pimpinan'   => 'required|string|max:255',
            'kontak_pimpinan' => 'required|string|max:255',
            'provinsi' => 'nullable|string|max:100',
            'kota'     => 'nullable|string|max:100',
        ]);

        $perusahaan->update($data);

        return redirect()->route('admin.perusahaan.index')
            ->with('success', 'Perusahaan berhasil diubah.');
    }

    // HAPUS
    public function destroy(Perusahaan $perusahaan)
    {
        if ($perusahaan->pekerjaan()->exists()) {
            return back()->with('error', 'Perusahaan masih dipakai data pekerjaan alumni, tidak bisa dihapus.');
        }

        $perusahaan->delete();

        return redirect()->route('admin.perusahaan.index')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }
}