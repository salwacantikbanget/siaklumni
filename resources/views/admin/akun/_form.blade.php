<div class="mb-4">
    <label class="block mb-1 font-medium">Nama</label>
    <input type="text" name="name" value="{{ old('name', $item?->name) }}"
           class="w-full border-gray-300 rounded">
    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Email</label>
    <input type="email" name="email" value="{{ old('email', $item?->email) }}"
           class="w-full border-gray-300 rounded">
    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Peran</label>
    @if ($item && $item->id === auth()->id())
        <p class="p-2 bg-gray-100 rounded">{{ ucfirst($item->role) }}
            <span class="text-sm text-gray-500">(peran akun sendiri tidak bisa diubah)</span>
        </p>
        <input type="hidden" name="role" value="{{ $item->role }}">
    @else
        <select name="role" class="w-full border-gray-300 rounded">
            @foreach (['admin' => 'Admin', 'kaprodi' => 'Kaprodi', 'alumni' => 'Alumni'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('role', $item?->role ?? 'alumni') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    @endif
    @error('role') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Password</label>
    <input type="password" name="password" autocomplete="new-password"
           class="w-full border-gray-300 rounded">
    @if ($item)
        <p class="text-sm text-gray-500">Kosongkan jika tidak ingin mengganti password.</p>
    @else
        <p class="text-sm text-gray-500">Minimal 8 karakter.</p>
    @endif
    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    <a href="{{ route('admin.akun.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
</div>