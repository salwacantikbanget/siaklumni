<div class="mb-4">
    <label class="block mb-1 font-medium">Judul</label>
    <input type="text" name="judul" value="{{ old('judul', $item?->judul) }}"
           class="w-full border-gray-300 rounded">
    @error('judul') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Jenis</label>
    <select name="jenis" class="w-full border-gray-300 rounded">
        <option value="pengumuman" @selected(old('jenis', $item?->jenis) === 'pengumuman')>Pengumuman</option>
        <option value="profil" @selected(old('jenis', $item?->jenis) === 'profil')>Profil</option>
    </select>
    @error('jenis') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Isi</label>
    <textarea name="isi" rows="6" class="w-full border-gray-300 rounded">{{ old('isi', $item?->isi) }}</textarea>
    @error('isi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('admin.informasi-prodi.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>