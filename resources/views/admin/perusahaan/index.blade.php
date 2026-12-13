<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Data Perusahaan</h1>
            <a href="{{ route('admin.perusahaan.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <table class="w-full bg-white shadow rounded text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama Perusahaan</th>
                    <th class="p-3">Pimpinan</th>
                    <th class="p-3">Kontak</th>
                    <th class="p-3">Lokasi</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr class="border-t">
                        <td class="p-3">{{ $item->nama }}</td>
                        <td class="p-3">{{ $item->nama_pimpinan }}</td>
                        <td class="p-3">{{ $item->kontak_pimpinan }}</td>
                        <td class="p-3">{{ collect([$item->kota, $item->provinsi])->filter()->implode(', ') ?: '-' }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.perusahaan.edit', $item) }}"
                               class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>
                            <form method="POST" action="{{ route('admin.perusahaan.destroy', $item) }}"
                                  onsubmit="return confirm('Yakin hapus perusahaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-gray-500">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>