<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlumniController extends Controller
{
    // LIHAT
    public function index()
    {
        $data = Alumni::with('user')->latest()->get();

        return view('admin.alumni.index', compact('data'));
    }

    // TAMBAH (form): hanya akun alumni yang belum punya data alumni
    public function create()
    {
        $users = User::where('role', 'alumni')
            ->whereDoesntHave('alumni')
            ->orderBy('name')
            ->get();

        return view('admin.alumni.create', compact('users'));
    }

    // TAMBAH (simpan)
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'           => 'required|exists:users,id|unique:alumni,user_id',
            'nama'              => 'required|string|max:255',
            'nim'               => 'required|string|max:20|unique:alumni,nim',
            'angkatan'          => 'required|digits:4',
            'tahun_lulus'       => 'nullable|digits:4',
            'no_hp'             => 'nullable|string|max:20',
            'status_verifikasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        Alumni::create($data);

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil ditambahkan.');
    }

    // UBAH (form)
    public function edit(Alumni $alumni)
    {
        return view('admin.alumni.edit', ['item' => $alumni->load('user')]);
    }

    // UBAH (simpan)
    public function update(Request $request, Alumni $alumni)
    {
        $data = $request->validate([
            'nama'              => 'required|string|max:255',
            'nim'               => ['required', 'string', 'max:20', Rule::unique('alumni', 'nim')->ignore($alumni->id)],
            'angkatan'          => 'required|digits:4',
            'tahun_lulus'       => 'nullable|digits:4',
            'no_hp'             => 'nullable|string|max:20',
            'status_verifikasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        $alumni->update($data);

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil diubah.');
    }

    // HAPUS
    public function destroy(Alumni $alumni)
    {
        $alumni->delete();

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil dihapus.');
    }
}