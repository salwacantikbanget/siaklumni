<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformasiProdi;
use Illuminate\Http\Request;

class InformasiProdiController extends Controller
{
    // LIHAT: tampilkan semua data
    public function index()
    {
        $data = InformasiProdi::latest()->get();

        return view('admin.informasi-prodi.index', compact('data'));
    }

    // TAMBAH (1): tampilkan form kosong
    public function create()
    {
        return view('admin.informasi-prodi.create');
    }

    // TAMBAH (2): simpan data dari form
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
            'jenis' => 'required|in:profil,pengumuman',
        ]);

        InformasiProdi::create($data);

        return redirect()->route('admin.informasi-prodi.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    // UBAH (1): tampilkan form berisi data lama
    public function edit(InformasiProdi $informasiProdi)
    {
        return view('admin.informasi-prodi.edit', ['item' => $informasiProdi]);
    }

    // UBAH (2): simpan perubahan
    public function update(Request $request, InformasiProdi $informasiProdi)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
            'jenis' => 'required|in:profil,pengumuman',
        ]);

        $informasiProdi->update($data);

        return redirect()->route('admin.informasi-prodi.index')
            ->with('success', 'Data berhasil diubah.');
    }

    // HAPUS
    public function destroy(InformasiProdi $informasiProdi)
    {
        $informasiProdi->delete();

        return redirect()->route('admin.informasi-prodi.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}