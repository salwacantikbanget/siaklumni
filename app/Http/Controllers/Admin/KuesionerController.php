<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KuesionerController extends Controller
{
    // LIHAT
    public function index()
    {
        $data = Kuesioner::with(['alumni', 'perusahaan'])->latest()->get();

        return view('admin.kuesioner.index', compact('data'));
    }

    // TAMBAH (form): pilih salah satu data pekerjaan alumni
    public function create()
    {
        $pekerjaan = Pekerjaan::with(['alumni', 'perusahaan'])->latest()->get();

        return view('admin.kuesioner.create', compact('pekerjaan'));
    }

    // TAMBAH (simpan): buat kuesioner + token unik
    public function store(Request $request)
    {
        $request->validate([
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
        ]);

        $pekerjaan = Pekerjaan::findOrFail($request->pekerjaan_id);

        // cegah kuesioner ganda untuk pasangan alumni + perusahaan yang sama
        $sudahAda = Kuesioner::where('alumni_id', $pekerjaan->alumni_id)
            ->where('perusahaan_id', $pekerjaan->perusahaan_id)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'pekerjaan_id' => 'Kuesioner untuk alumni dan perusahaan ini sudah pernah dibuat.',
            ]);
        }

        Kuesioner::create([
            'alumni_id'     => $pekerjaan->alumni_id,
            'perusahaan_id' => $pekerjaan->perusahaan_id,
            'token'         => Str::random(40),
            'status'        => 'belum_diisi',
        ]);

        return redirect()->route('admin.kuesioner.index')
            ->with('success', 'Kuesioner dibuat. Salin tautannya lalu kirim ke pihak perusahaan.');
    }

    // UBAH: tandai bahwa tautan sudah dikirim ke perusahaan
    public function tandaiTerkirim(Kuesioner $kuesioner)
    {
        if ($kuesioner->status === 'sudah_diisi') {
            return back()->with('error', 'Kuesioner ini sudah diisi oleh perusahaan.');
        }

        $kuesioner->update([
            'status'       => 'terkirim',
            'dikirim_pada' => now(),
        ]);

        return back()->with('success', 'Status diubah menjadi terkirim.');
    }

    // HAPUS
    public function destroy(Kuesioner $kuesioner)
    {
        $kuesioner->delete();

        return redirect()->route('admin.kuesioner.index')
            ->with('success', 'Kuesioner berhasil dihapus.');
    }
}