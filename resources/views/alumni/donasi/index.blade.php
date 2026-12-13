<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Donasi untuk Prodi</h1>
            <div class="flex gap-2">
                <a href="{{ route('alumni.dashboard') }}" class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
                <a href="{{ route('alumni.donasi.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="mb-4 p-4 bg-indigo-50 rounded">
            Total donasi kamu:
            <strong>Rp {{ number_format($data->sum('nominal'), 0, ',', '.') }}</strong>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Nominal</th>
                        <th class="p-3">Tujuan</th>
                        <th class="p-3">Bukti</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->tanggal->format('d/m/Y') }}</td>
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
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('alumni.donasi.edit', $item) }}"
                                   class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>
                                <form method="POST" action="{{ route('alumni.donasi.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus catatan donasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-3 text-gray-500">Belum ada catatan donasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>