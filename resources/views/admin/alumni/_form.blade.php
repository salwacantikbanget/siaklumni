@if ($item)
    <div class="mb-4 p-3 bg-gray-100 rounded">
        Akun: <strong>{{ $item->user->name }}</strong> ({{ $item->user->email }})
    </div>
@else
    <div class="mb-4">
        <label class="block mb-1 font-medium">Akun Alumni</label>
        <select name="user_id" class="w-full border-gray-300 rounded">
            <option value="">-- Pilih akun --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        @error('user_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        @if ($users->isEmpty())
            <p class="text-sm text-gray-500 mt-1">Belum ada akun alumni yang tersedia. Buat akun lewat halaman Register dulu.</p>
        @endif
    </div>
@endif

<div class="mb-4">
    <label class="block mb-1 font-medium">Nama Lengkap</label>
    <input type="text" name="nama" value="{{ old('nama', $item?->nama) }}"
           class="w-full border-gray-300 rounded">
    @error('nama') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">NIM</label>
    <input type="text" name="nim" value="{{ old('nim', $item?->nim) }}"
           class="w-full border-gray-300 rounded">
    @error('nim') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block mb-1 font-medium">Angkatan</label>
        <input type="text" name="angkatan" maxlength="4" placeholder="2022"
               value="{{ old('angkatan', $item?->angkatan) }}"
               class="w-full border-gray-300 rounded">
        @error('angkatan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block mb-1 font-medium">Tahun Lulus</label>
        <input type="text" name="tahun_lulus" maxlength="4" placeholder="2026"
               value="{{ old('tahun_lulus', $item?->tahun_lulus) }}"
               class="w-full border-gray-300 rounded">
        @error('tahun_lulus') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">No. HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp', $item?->no_hp) }}"
           class="w-full border-gray-300 rounded">
    @error('no_hp') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Status Verifikasi</label>
    <select name="status_verifikasi" class="w-full border-gray-300 rounded">
        @foreach (['pending', 'disetujui', 'ditolak'] as $status)
            <option value="{{ $status }}"
                @selected(old('status_verifikasi', $item?->status_verifikasi ?? 'pending') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status_verifikasi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('admin.alumni.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>