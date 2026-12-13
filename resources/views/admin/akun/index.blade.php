<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Akun Pengguna</h1>
            <a href="{{ route('admin.akun.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        @php
            $warna = [
                'admin'   => 'bg-red-100 text-red-800',
                'kaprodi' => 'bg-blue-100 text-blue-800',
                'alumni'  => 'bg-green-100 text-green-800',
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Peran</th>
                        <th class="p-3">Data Alumni</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ $item->name }}
                                @if ($item->id === auth()->id())
                                    <span class="text-xs text-gray-500">(kamu)</span>
                                @endif
                            </td>
                            <td class="p-3">{{ $item->email }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-sm {{ $warna[$item->role] ?? 'bg-gray-100' }}">
                                    {{ ucfirst($item->role) }}
                                </span>
                            </td>
                            <td class="p-3">
                                {{ $item->role === 'alumni' ? ($item->alumni_count ? 'Sudah diisi' : 'Belum diisi') : '-' }}
                            </td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('admin.akun.edit', $item) }}"
                                   class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>

                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.akun.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>