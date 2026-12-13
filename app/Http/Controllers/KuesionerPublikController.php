<?php

namespace App\Http\Controllers;

use App\Models\JawabanKuesioner;
use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KuesionerPublikController extends Controller
{
    // tampilkan form (atau pesan "sudah diisi")
    public function tampil(string $token)
    {
        $kuesioner = Kuesioner::with(['alumni', 'perusahaan'])
            ->where('token', $token)
            ->firstOrFail();

        return view('publik.kuesioner', compact('kuesioner'));
    }

    // simpan jawaban
    public function kirim(Request $request, string $token)
    {
        $kuesioner = Kuesioner::where('token', $token)->firstOrFail();

        // kuesioner hanya boleh diisi satu kali
        if ($kuesioner->status === 'sudah_diisi') {
            return redirect()->route('kuesioner.publik', $token);
        }

        $data = $request->validate([
            'nama_pengisi'     => 'nullable|string|max:255',
            'nilai_etika'      => 'required|integer|between:1,5',
            'nilai_keahlian'   => 'required|integer|between:1,5',
            'nilai_komunikasi' => 'required|integer|between:1,5',
            'saran'            => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($kuesioner, $data) {
            JawabanKuesioner::create($data + ['kuesioner_id' => $kuesioner->id]);
            $kuesioner->update(['status' => 'sudah_diisi']);
        });

        return redirect()->route('kuesioner.publik', $token)
            ->with('success', 'Terima kasih, penilaian Anda sudah kami terima.');
    }
}