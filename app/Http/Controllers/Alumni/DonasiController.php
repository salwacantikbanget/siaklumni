<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonasiController extends Controller
{
    // LIHAT: hanya donasi milik alumni yang login
    public function index(Request $request)
    {
        $alumni = $request->user()->alumni;
        if (! $alumni) {
            return $this->belumIsiProfil();
        }

        $data = $alumni->donasi()->latest('tanggal')->get();

        return view('alumni.donasi.index', compact('data'));
    }

    // TAMBAH (form)
    public function create(Request $request)
    {
        if (! $request->user()->alumni) {
            return $this->belumIsiProfil();
        }

        return view('alumni.donasi.create');
    }

    // TAMBAH (simpan)
    public function store(Request $request)
    {
        $alumni = $request->user()->alumni;
        if (! $alumni) {
            return $this->belumIsiProfil();
        }

        $data = $request->validate($this->aturan());

        unset($data['bukti_donasi']);
        if ($request->hasFile('bukti_donasi')) {
            $data['bukti_donasi'] = $request->file('bukti_donasi')->store('bukti-donasi', 'public');
        }

        $alumni->donasi()->create($data);

        return redirect()->route('alumni.donasi.index')
            ->with('success', 'Donasi berhasil dicatat.');
    }

    // UBAH (form)
    public function edit(Request $request, Donasi $donasi)
    {
        $this->pastikanMilikSaya($request, $donasi);

        return view('alumni.donasi.edit', ['item' => $donasi]);
    }

    // UBAH (simpan)
    public function update(Request $request, Donasi $donasi)
    {
        $this->pastikanMilikSaya($request, $donasi);

        $data = $request->validate($this->aturan());

        unset($data['bukti_donasi']);
        if ($request->hasFile('bukti_donasi')) {
            // hapus file lama kalau diganti
            if ($donasi->bukti_donasi) {
                Storage::disk('public')->delete($donasi->bukti_donasi);
            }
            $data['bukti_donasi'] = $request->file('bukti_donasi')->store('bukti-donasi', 'public');
        }

        $donasi->update($data);

        return redirect()->route('alumni.donasi.index')
            ->with('success', 'Donasi berhasil diubah.');
    }

    // HAPUS
    public function destroy(Request $request, Donasi $donasi)
    {
        $this->pastikanMilikSaya($request, $donasi);

        if ($donasi->bukti_donasi) {
            Storage::disk('public')->delete($donasi->bukti_donasi);
        }

        $donasi->delete();

        return redirect()->route('alumni.donasi.index')
            ->with('success', 'Donasi berhasil dihapus.');
    }

    // ---------- fungsi bantu ----------

    private function aturan(): array
    {
        return [
            'nominal'      => 'required|integer|min:1000',
            'tujuan'       => 'required|string|max:255',
            'tanggal'      => 'required|date|before_or_equal:today',
            'bukti_donasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    private function pastikanMilikSaya(Request $request, Donasi $donasi): void
    {
        abort_if($donasi->alumni_id !== $request->user()->alumni?->id, 403);
    }

    private function belumIsiProfil()
    {
        return redirect()->route('alumni.profil.edit')
            ->with('error', 'Isi data diri dulu sebelum mencatat donasi.');
    }
}