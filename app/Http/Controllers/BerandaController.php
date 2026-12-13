<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\InformasiProdi;
use App\Models\Pekerjaan;

class BerandaController extends Controller
{
    public function index()
    {
        $profil = InformasiProdi::where('jenis', 'profil')->latest()->first();
        $pengumuman = InformasiProdi::where('jenis', 'pengumuman')->latest()->take(5)->get();

        $idAlumni = Alumni::where('status_verifikasi', 'disetujui')->pluck('id');

        $totalAlumni = $idAlumni->count();
        $bekerja = Pekerjaan::whereIn('alumni_id', $idAlumni)->distinct('alumni_id')->count('alumni_id');
        $perusahaan = Pekerjaan::whereIn('alumni_id', $idAlumni)->distinct('perusahaan_id')->count('perusahaan_id');

        return view('beranda', compact('profil', 'pengumuman', 'totalAlumni', 'bekerja', 'perusahaan'));
    }
}