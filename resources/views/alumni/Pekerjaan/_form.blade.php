@php
    $pilihPerusahaan = old('perusahaan_id', $item?->perusahaan_id);
@endphp

<div class="mb-4">
    <label class="block mb-1 font-medium">Perusahaan</label>
    <select name="perusahaan_id" id="perusahaan_id" class="w-full border-gray-300 rounded">
        <option value="">+ Perusahaan baru (belum ada di daftar)</option>
        @foreach ($perusahaan as $p)
            <option value="{{ $p->id }}" @selected($pilihPerusahaan == $p->id)>{{ $p->nama }}</option>
        @endforeach
    </select>
    @error('perusahaan_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div id="perusahaan-baru" class="mb-4 p-4 bg-gray-50 border rounded {{ $pilihPerusahaan ? 'hidden' : '' }}">
    <p class="font-medium mb-3">Data perusahaan baru</p>

    <div class="mb-3">
        <label class="block mb-1 text-sm">Nama Perusahaan</label>
        <input type="text" name="perusahaan_nama" value="{{ old('perusahaan_nama') }}"
               class="w-full border-gray-300 rounded">
        @error('perusahaan_nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-3">
        <label class="block mb-1 text-sm">Alamat</label>
        <textarea name="perusahaan_alamat" rows="2"
                  class="w-full border-gray-300 rounded">{{ old('perusahaan_alamat') }}</textarea>
    @include('partials.wilayah', [
        'namaProvinsi' => 'perusahaan_provinsi',
        'namaKota'     => 'perusahaan_kota',
        'provinsi'     => old('perusahaan_provinsi'),
        'kota'         => old('perusahaan_kota'),
    ])
    </div>

    <div class="mb-3">
        <label class="block mb-1 text-sm">Nama Pimpinan / Penanggung Jawab</label>
        <input type="text" name="perusahaan_pimpinan" value="{{ old('perusahaan_pimpinan') }}"
               class="w-full border-gray-300 rounded">
        @error('perusahaan_pimpinan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm">Kontak Pimpinan (email atau no. HP)</label>
        <input type="text" name="perusahaan_kontak" value="{{ old('perusahaan_kontak') }}"
               class="w-full border-gray-300 rounded">
        @error('perusahaan_kontak') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Jabatan</label>
    <input type="text" name="jabatan" value="{{ old('jabatan', $item?->jabatan) }}"
           class="w-full border-gray-300 rounded">
    @error('jabatan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block mb-1 font-medium">Tahun Mulai Bekerja</label>
        <input type="text" name="tahun_mulai" maxlength="4" placeholder="2026"
               value="{{ old('tahun_mulai', $item?->tahun_mulai) }}"
               class="w-full border-gray-300 rounded">
        @error('tahun_mulai') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">Masa Tunggu Kerja (bulan)</label>
        <input type="number" name="masa_tunggu" min="0" max="120"
               value="{{ old('masa_tunggu', $item?->masa_tunggu) }}"
               class="w-full border-gray-300 rounded">
        @error('masa_tunggu') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Kesesuaian dengan Bidang Studi</label>
    <select name="kesesuaian_bidang" class="w-full border-gray-300 rounded">
        @foreach (['sesuai' => 'Sesuai', 'cukup_sesuai' => 'Cukup sesuai', 'tidak_sesuai' => 'Tidak sesuai'] as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('kesesuaian_bidang', $item?->kesesuaian_bidang) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('kesesuaian_bidang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Rentang Penghasilan per Bulan</label>
    <select name="rentang_penghasilan" class="w-full border-gray-300 rounded">
        <option value="">-- Pilih --</option>
        @foreach (\App\Models\Pekerjaan::RENTANG_PENGHASILAN as $rentang)
            <option value="{{ $rentang }}" @selected(old('rentang_penghasilan', $item?->rentang_penghasilan) === $rentang)>{{ $rentang }}</option>
        @endforeach
    </select>
    @error('rentang_penghasilan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('alumni.pekerjaan.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>

<script>
    // tampilkan kotak "perusahaan baru" hanya kalau pilihan perusahaan dikosongkan
    const pilih = document.getElementById('perusahaan_id');
    const kotak = document.getElementById('perusahaan-baru');
    function atur() { kotak.classList.toggle('hidden', pilih.value !== ''); }
    pilih.addEventListener('change', atur);
    atur();
</script>