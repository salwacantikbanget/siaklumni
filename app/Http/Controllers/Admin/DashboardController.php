<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Donasi;
use App\Models\Kuesioner;
use App\Models\Pekerjaan;
use App\Models\Perusahaan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // jumlah alumni per status verifikasi, contoh: ['pending' => 3, 'disetujui' => 5]
        $statusAlumni = Alumni::selectRaw('status_verifikasi, count(*) as total')
            ->groupBy('status_verifikasi')
            ->pluck('total', 'status_verifikasi');

        // jumlah kuesioner per status
        $statusKuesioner = Kuesioner::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'alumniPending'   => $statusAlumni['pending'] ?? 0,
            'totalAlumni'     => $statusAlumni->sum(),
            'totalPerusahaan' => Perusahaan::count(),
            'totalAkun'       => User::count(),
            'totalPekerjaan'  => Pekerjaan::count(),
            'donasiTotal'     => Donasi::sum('nominal'),
            'statusKuesioner' => $statusKuesioner,
        ]);
    }
}