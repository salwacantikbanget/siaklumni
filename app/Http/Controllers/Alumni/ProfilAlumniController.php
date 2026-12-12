<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilAlumniController extends Controller
{
    // tampilkan form (kosong kalau belum pernah diisi, terisi kalau sudah)
    public function edit(Request $request)
    {
        $alumni = $request->user()->alumni;

        return view('alumni.profil', compact('alumni'));
    }

    // simpan (tambah kalau belum ada, ubah kalau sudah ada)
    public function simpan(Request $request)
    {
        $user = $request->user();
        $alumni = $user->alumni;

        $data = $request->validate([
            'nama'        => 'required|string|max:255',
            'nim'         => ['required', 'string', 'max:20', Rule::unique('alumni', 'nim')->ignore($alumni?->id)],
            'angkatan'    => 'required|digits:4',
            'tahun_lulus' => 'nullable|digits:4',
            'no_hp'       => 'nullable|string|max:20',
        ]);

        // setiap perubahan harus diperiksa ulang oleh admin
        $data['status_verifikasi'] = 'pending';

        Alumni::updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->route('alumni.dashboard')
            ->with('success', 'Data berhasil disimpan dan menunggu verifikasi admin.');
    }
}