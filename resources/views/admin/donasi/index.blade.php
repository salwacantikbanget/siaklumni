<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-1">Data Donasi Alumni</h1>
        <p class="text-sm text-gray-600 mb-4">Hanya untuk dilihat. Data diisi oleh alumni.</p>

        <form method="GET" action="{{ route('admin.donasi.index') }}" class="flex gap-2 mb-4">
            <input type="text" name="cari" value="{{ $cari }}"
                   placeholder="Cari nama alumni atau tujuan donasi"
                   class="w-full md:w-96 border-gray-300 rounded">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.donasi.index') }}" class="px-4 py-2 bg-gray-200 rounded">Reset</a>
            @endif
        </form>

        <div class="mb-4 p-4 bg-indigo-50 rounded">
            Total ({{ $data->count() }} data):
            <strong>Rp {{ number_format($data->sum('nominal'), 0, ',', '.') }}</strong>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Alumni</th>
                        <th class="p-3">Nominal</th>
                        <th class="p-3">Tujuan</th>
                        <th class="p-3">Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $item->alumni->nama }}</td>
                            <td class="p-3">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td class="p-3">{{ $item->tujuan }}</td>
                            <td class="p-3">
                                @if ($item->bukti_donasi)
                                    <a href="{{ asset('storage/' . $item->bukti_donasi) }}" target="_blank"
                                       class="text-indigo-600 underline">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-3 text-gray-500">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>