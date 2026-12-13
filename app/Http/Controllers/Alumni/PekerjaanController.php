<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Pekerjaan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PekerjaanController extends Controller
{
    // LIHAT: hanya pekerjaan milik alumni yang login
    public function index(Request $request)
    {
        $alumni = $request->user()->alumni;
        if (! $alumni) {
            return $this->belumIsiProfil();
        }

        $data = $alumni->pekerjaan()->with('perusahaan')->latest()->get();

        return view('alumni.pekerjaan.index', compact('data'));
    }

    // TAMBAH (form)
    public function create(Request $request)
    {
        if (! $request->user()->alumni) {
            return $this->belumIsiProfil();
        }

        $perusahaan = Perusahaan::orderBy('nama')->get();

        return view('alumni.pekerjaan.create', compact('perusahaan'));
    }

    // TAMBAH (simpan)
    public function store(Request $request)
    {
        $alumni = $request->user()->alumni;
        if (! $alumni) {
            return $this->belumIsiProfil();
        }

        $data = $request->validate($this->aturan());

        $alumni->pekerjaan()->create([
            'perusahaan_id'       => $this->tentukanPerusahaan($data),
            'jabatan'             => $data['jabatan'],
            'tahun_mulai'         => $data['tahun_mulai'],
            'masa_tunggu'         => $data['masa_tunggu'] ?? null,
            'kesesuaian_bidang'   => $data['kesesuaian_bidang'],
            'rentang_penghasilan' => $data['rentang_penghasilan'],
            'perusahaan_provinsi' => 'nullable|string|max:100',
            'perusahaan_kota'     => 'nullable|string|max:100',
        ]);

        return redirect()->route('alumni.pekerjaan.index')
            ->with('success', 'Pekerjaan berhasil ditambahkan.');
    }

    // UBAH (form)
    public function edit(Request $request, Pekerjaan $pekerjaan)
    {
        $this->pastikanMilikSaya($request, $pekerjaan);

        $perusahaan = Perusahaan::orderBy('nama')->get();

        return view('alumni.pekerjaan.edit', ['item' => $pekerjaan, 'perusahaan' => $perusahaan]);
    }

    // UBAH (simpan)
    public function update(Request $request, Pekerjaan $pekerjaan)
    {
        $this->pastikanMilikSaya($request, $pekerjaan);

        $data = $request->validate($this->aturan());

        $pekerjaan->update([
            'perusahaan_id'       => $this->tentukanPerusahaan($data),
            'jabatan'             => $data['jabatan'],
            'tahun_mulai'         => $data['tahun_mulai'],
            'masa_tunggu'         => $data['masa_tunggu'] ?? null,
            'kesesuaian_bidang'   => $data['kesesuaian_bidang'],
            'rentang_penghasilan' => $data['rentang_penghasilan'],
        ]);

        return redirect()->route('alumni.pekerjaan.index')
            ->with('success', 'Pekerjaan berhasil diubah.');
    }

    // HAPUS
    public function destroy(Request $request, Pekerjaan $pekerjaan)
    {
        $this->pastikanMilikSaya($request, $pekerjaan);

        $pekerjaan->delete();

        return redirect()->route('alumni.pekerjaan.index')
            ->with('success', 'Pekerjaan berhasil dihapus.');
    }

    // ---------- fungsi bantu ----------

    private function aturan(): array
    {
        return [
            'perusahaan_id'       => 'nullable|exists:perusahaan,id',
            'perusahaan_nama'     => 'required_without:perusahaan_id|nullable|string|max:255',
            'perusahaan_alamat'   => 'nullable|string',
            'perusahaan_pimpinan' => 'required_without:perusahaan_id|nullable|string|max:255',
            'perusahaan_kontak'   => 'required_without:perusahaan_id|nullable|string|max:255',
            'jabatan'             => 'required|string|max:255',
            'tahun_mulai'         => 'required|digits:4',
            'masa_tunggu'         => 'nullable|integer|min:0|max:120',
            'kesesuaian_bidang'   => 'required|in:sesuai,cukup_sesuai,tidak_sesuai',
            'rentang_penghasilan' => ['required', Rule::in(Pekerjaan::RENTANG_PENGHASILAN)],
        ];
    }

    // pakai perusahaan yang dipilih, atau buat perusahaan baru dari isian form
    private function tentukanPerusahaan(array $data): int
    {
        if (! empty($data['perusahaan_id'])) {
            return (int) $data['perusahaan_id'];
        }

        return Perusahaan::create([
            'nama'            => $data['perusahaan_nama'],
            'alamat'          => $data['perusahaan_alamat'] ?? null,
            'nama_pimpinan'   => $data['perusahaan_pimpinan'],
            'kontak_pimpinan' => $data['perusahaan_kontak'],
            'provinsi' => $data['perusahaan_provinsi'] ?? null,
            'kota'     => $data['perusahaan_kota'] ?? null,
        ])->id;
    }

    // tolak (403) kalau pekerjaan ini bukan milik alumni yang login
    private function pastikanMilikSaya(Request $request, Pekerjaan $pekerjaan): void
    {
        abort_if($pekerjaan->alumni_id !== $request->user()->alumni?->id, 403);
    }

    private function belumIsiProfil()
    {
        return redirect()->route('alumni.profil.edit')
            ->with('error', 'Isi data diri dulu sebelum mengelola pekerjaan.');
    }
}