<div class="mb-4">
    <label class="block mb-1 font-medium">Nama Perusahaan</label>
    <input type="text" name="nama" value="{{ old('nama', $item?->nama) }}"
           class="w-full border-gray-300 rounded">
    @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Alamat</label>
    <textarea name="alamat" rows="3" class="w-full border-gray-300 rounded">{{ old('alamat', $item?->alamat) }}</textarea>
    @error('alamat') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    @include('partials.wilayah', [
    'namaProvinsi' => 'provinsi',
    'namaKota'     => 'kota',
    'provinsi'     => old('provinsi', $item?->provinsi),
    'kota'         => old('kota', $item?->kota),
])
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Nama Pimpinan</label>
    <input type="text" name="nama_pimpinan" value="{{ old('nama_pimpinan', $item?->nama_pimpinan) }}"
           class="w-full border-gray-300 rounded">
    @error('nama_pimpinan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Kontak Pimpinan (email atau no. HP)</label>
    <input type="text" name="kontak_pimpinan" value="{{ old('kontak_pimpinan', $item?->kontak_pimpinan) }}"
           class="w-full border-gray-300 rounded">
    @error('kontak_pimpinan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('admin.perusahaan.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>