<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;

class DataDonasiController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $data = Donasi::with('alumni')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('tujuan', 'like', "%{$cari}%")
                  ->orWhereHas('alumni', fn ($a) => $a->where('nama', 'like', "%{$cari}%"));
            })
            ->latest('tanggal')
            ->get();

        return view('admin.donasi.index', compact('data', 'cari'));
    }
}