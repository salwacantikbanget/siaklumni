<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-1">Data Pekerjaan Alumni</h1>
        <p class="text-sm text-gray-600 mb-4">Hanya untuk dilihat. Data diisi oleh alumni.</p>

        <form method="GET" action="{{ route('admin.pekerjaan.index') }}" class="flex gap-2 mb-4">
            <input type="text" name="cari" value="{{ $cari }}"
                   placeholder="Cari nama alumni, perusahaan, atau jabatan"
                   class="w-full md:w-96 border-gray-300 rounded">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.pekerjaan.index') }}" class="px-4 py-2 bg-gray-200 rounded">Reset</a>
            @endif
        </form>

        <p class="text-sm text-gray-500 mb-2">{{ $data->count() }} data</p>

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Alumni</th>
                        <th class="p-3">Perusahaan</th>
                        <th class="p-3">Jabatan</th>
                        <th class="p-3">Mulai</th>
                        <th class="p-3">Masa Tunggu</th>
                        <th class="p-3">Kesesuaian</th>
                        <th class="p-3">Penghasilan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->alumni->nama }}</td>
                            <td class="p-3">{{ $item->perusahaan->nama }}</td>
                            <td class="p-3">{{ $item->jabatan }}</td>
                            <td class="p-3">{{ $item->tahun_mulai }}</td>
                            <td class="p-3">{{ $item->masa_tunggu !== null ? $item->masa_tunggu . ' bulan' : '-' }}</td>
                            <td class="p-3">{{ ucfirst(str_replace('_', ' ', $item->kesesuaian_bidang)) }}</td>
                            <td class="p-3">{{ $item->rentang_penghasilan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-3 text-gray-500">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>