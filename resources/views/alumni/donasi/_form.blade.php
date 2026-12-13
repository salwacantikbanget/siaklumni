<div class="mb-4">
    <label class="block mb-1 font-medium">Nominal (Rp)</label>
    <input type="number" name="nominal" min="1000" value="{{ old('nominal', $item?->nominal) }}"
           class="w-full border-gray-300 rounded">
    @error('nominal') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Tujuan Donasi</label>
    <input type="text" name="tujuan" placeholder="Contoh: Beasiswa mahasiswa, Perbaikan laboratorium"
           value="{{ old('tujuan', $item?->tujuan) }}"
           class="w-full border-gray-300 rounded">
    @error('tujuan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Tanggal Donasi</label>
    <input type="date" name="tanggal" value="{{ old('tanggal', $item?->tanggal?->format('Y-m-d')) }}"
           class="w-full border-gray-300 rounded">
    @error('tanggal') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Bukti Donasi (JPG, PNG, atau PDF, maks. 2 MB)</label>
    @if ($item?->bukti_donasi)
        <p class="text-sm mb-1">
            File saat ini:
            <a href="{{ asset('storage/' . $item->bukti_donasi) }}" target="_blank"
               class="text-indigo-600 underline">Lihat</a>
            (kosongkan kolom di bawah jika tidak ingin mengganti)
        </p>
    @endif
    <input type="file" name="bukti_donasi" accept=".jpg,.jpeg,.png,.pdf"
           class="w-full border border-gray-300 rounded p-2">
    @error('bukti_donasi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('alumni.donasi.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>