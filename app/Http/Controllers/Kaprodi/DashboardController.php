<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Donasi;
use App\Models\JawabanKuesioner;
use App\Models\Kuesioner;

class DashboardController extends Controller
{
    // tampilkan dashboard rekap
    public function index()
    {
        return view('kaprodi.dashboard', $this->statistik());
    }

    // unduh rekap sebagai file CSV (bisa dibuka di Excel)
    public function unduh()
    {
        $alumni = Alumni::with('pekerjaan.perusahaan')
            ->where('status_verifikasi', 'disetujui')
            ->orderBy('angkatan')
            ->orderBy('nama')
            ->get();

        // jawaban kuesioner, dicari lewat pasangan alumni + perusahaan
        $kuesioner = Kuesioner::with('jawaban')
            ->where('status', 'sudah_diisi')
            ->get()
            ->keyBy(fn ($k) => $k->alumni_id . '-' . $k->perusahaan_id);

        $baris = [[
            'Nama', 'NIM', 'Angkatan', 'Tahun Lulus', 'Perusahaan', 'Jabatan',
            'Tahun Mulai', 'Masa Tunggu (bulan)', 'Kesesuaian Bidang', 'Rentang Penghasilan',
            'Nilai Etika', 'Nilai Keahlian', 'Nilai Komunikasi',
        ]];

        foreach ($alumni as $a) {
            // alumni yang belum punya data pekerjaan tetap dicatat
            if ($a->pekerjaan->isEmpty()) {
                $baris[] = [$a->nama, $a->nim, $a->angkatan, $a->tahun_lulus, '', '', '', '', '', '', '', '', ''];
                continue;
            }

            foreach ($a->pekerjaan as $p) {
                $k = $kuesioner->get($a->id . '-' . $p->perusahaan_id);
                $j = $k?->jawaban;

                $baris[] = [
                    $a->nama, $a->nim, $a->angkatan, $a->tahun_lulus,
                    $p->perusahaan->nama, $p->jabatan, $p->tahun_mulai, $p->masa_tunggu,
                    str_replace('_', ' ', $p->kesesuaian_bidang), $p->rentang_penghasilan,
                    $j?->nilai_etika, $j?->nilai_keahlian, $j?->nilai_komunikasi,
                ];
            }
        }

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar huruf Indonesia tampil benar di Excel
            foreach ($baris as $b) {
                fputcsv($out, $b, ';', '"', '\\');
            }
            fclose($out);
        }, 'rekap-alumni-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // ---------- perhitungan ----------

    private function statistik(): array
    {
        // hanya alumni yang sudah diverifikasi admin
        $alumni = Alumni::with('pekerjaan')
            ->where('status_verifikasi', 'disetujui')
            ->get();

        $idAlumni = $alumni->pluck('id');
        $totalAlumni = $alumni->count();
        $terlacak = $alumni->filter(fn ($a) => $a->pekerjaan->isNotEmpty())->count();

        // gabungan semua pekerjaan dari alumni tersebut
        $pekerjaan = $alumni->flatMap(fn ($a) => $a->pekerjaan);

        // rekap per angkatan
        $perAngkatan = $alumni->groupBy('angkatan')->sortKeys()->map(function ($grup) {
            $bekerja = $grup->filter(fn ($a) => $a->pekerjaan->isNotEmpty())->count();
            $masaTunggu = $grup->flatMap(fn ($a) => $a->pekerjaan)
                ->whereNotNull('masa_tunggu')
                ->avg('masa_tunggu');

            return [
                'jumlah'      => $grup->count(),
                'bekerja'     => $bekerja,
                'persen'      => round($bekerja / $grup->count() * 100, 1),
                'masa_tunggu' => $masaTunggu,
            ];
        });

        // penilaian perusahaan untuk alumni tersebut
        $jawaban = JawabanKuesioner::whereHas('kuesioner', fn ($q) => $q->whereIn('alumni_id', $idAlumni))->get();

        // donasi alumni tersebut
        $donasi = Donasi::whereIn('alumni_id', $idAlumni);

        return [
            'totalAlumni'      => $totalAlumni,
            'terlacak'         => $terlacak,
            'persenTerlacak'   => $totalAlumni ? round($terlacak / $totalAlumni * 100, 1) : 0,
            'rataMasaTunggu'   => $pekerjaan->whereNotNull('masa_tunggu')->avg('masa_tunggu'),
            'totalPekerjaan'   => $pekerjaan->count(),
            'kesesuaian'       => $pekerjaan->countBy('kesesuaian_bidang'),
            'perAngkatan'      => $perAngkatan,
            'nilai'            => [
                'jumlah'     => $jawaban->count(),
                'etika'      => $jawaban->avg('nilai_etika'),
                'keahlian'   => $jawaban->avg('nilai_keahlian'),
                'komunikasi' => $jawaban->avg('nilai_komunikasi'),
            ],
            'statusKuesioner'  => Kuesioner::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'donasiJumlah'     => (clone $donasi)->count(),
            'donasiTotal'      => (clone $donasi)->sum('nominal'),
        ];
    }
}