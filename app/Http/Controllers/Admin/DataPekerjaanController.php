<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class DataPekerjaanController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $data = Pekerjaan::with(['alumni', 'perusahaan'])
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('jabatan', 'like', "%{$cari}%")
                  ->orWhereHas('alumni', fn ($a) => $a->where('nama', 'like', "%{$cari}%"))
                  ->orWhereHas('perusahaan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"));
            })
            ->latest()
            ->get();

        return view('admin.pekerjaan.index', compact('data', 'cari'));
    }
}