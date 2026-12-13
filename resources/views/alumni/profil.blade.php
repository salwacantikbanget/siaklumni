<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-2">{{ $alumni ? 'Ubah' : 'Isi' }} Data Diri</h1>
        <p class="text-sm text-gray-600 mb-4">
            Setiap kali disimpan, data akan diperiksa ulang oleh admin prodi.
        </p>

        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('alumni.profil.simpan') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $alumni?->nama ?? auth()->user()->name) }}"
                       class="w-full border-gray-300 rounded">
                @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $alumni?->nim) }}"
                       class="w-full border-gray-300 rounded">
                @error('nim') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1 font-medium">Angkatan</label>
                    <input type="text" name="angkatan" maxlength="4" placeholder="2022"
                           value="{{ old('angkatan', $alumni?->angkatan) }}"
                           class="w-full border-gray-300 rounded">
                    @error('angkatan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block mb-1 font-medium">Tahun Lulus</label>
                    <input type="text" name="tahun_lulus" maxlength="4" placeholder="2026"
                           value="{{ old('tahun_lulus', $alumni?->tahun_lulus) }}"
                           class="w-full border-gray-300 rounded">
                    @error('tahun_lulus') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $alumni?->no_hp) }}"
                       class="w-full border-gray-300 rounded">
                @error('no_hp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
                <a href="{{ route('alumni.dashboard') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>