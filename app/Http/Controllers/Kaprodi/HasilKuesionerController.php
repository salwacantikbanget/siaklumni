<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use Illuminate\Http\Request;

class HasilKuesionerController extends Controller
{
    public function index(Request $request)
    {
        $hanyaSaran = $request->boolean('saran');

        // semua kuesioner yang sudah dijawab perusahaan, terbaru di atas
        $semua = Kuesioner::with(['alumni', 'perusahaan', 'jawaban'])
            ->whereHas('jawaban')
            ->get()
            ->sortByDesc(fn ($k) => $k->jawaban->created_at)
            ->values();

        $ringkas = [
            'jumlah'     => $semua->count(),
            'etika'      => $semua->avg(fn ($k) => $k->jawaban->nilai_etika),
            'keahlian'   => $semua->avg(fn ($k) => $k->jawaban->nilai_keahlian),
            'komunikasi' => $semua->avg(fn ($k) => $k->jawaban->nilai_komunikasi),
            'adaSaran'   => $semua->filter(fn ($k) => filled($k->jawaban->saran))->count(),
        ];

        $data = $hanyaSaran
            ? $semua->filter(fn ($k) => filled($k->jawaban->saran))->values()
            : $semua;

        return view('kaprodi.hasil-kuesioner', compact('data', 'ringkas', 'hanyaSaran'));
    }
}