<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Riwayat Pekerjaan</h1>
            <div class="flex gap-2">
                <a href="{{ route('alumni.dashboard') }}" class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
                <a href="{{ route('alumni.pekerjaan.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Perusahaan</th>
                        <th class="p-3">Jabatan</th>
                        <th class="p-3">Mulai</th>
                        <th class="p-3">Masa Tunggu</th>
                        <th class="p-3">Kesesuaian</th>
                        <th class="p-3">Penghasilan</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->perusahaan->nama }}</td>
                            <td class="p-3">{{ $item->jabatan }}</td>
                            <td class="p-3">{{ $item->tahun_mulai }}</td>
                            <td class="p-3">{{ $item->masa_tunggu !== null ? $item->masa_tunggu . ' bulan' : '-' }}</td>
                            <td class="p-3">{{ ucfirst(str_replace('_', ' ', $item->kesesuaian_bidang)) }}</td>
                            <td class="p-3">{{ $item->rentang_penghasilan }}</td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('alumni.pekerjaan.edit', $item) }}"
                                   class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>
                                <form method="POST" action="{{ route('alumni.pekerjaan.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus data pekerjaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-3 text-gray-500">Belum ada data pekerjaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>