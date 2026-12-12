<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Data Alumni</h1>
            <a href="{{ route('admin.alumni.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        @php
            $warna = [
                'pending'   => 'bg-yellow-100 text-yellow-800',
                'disetujui' => 'bg-green-100 text-green-800',
                'ditolak'   => 'bg-red-100 text-red-800',
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Angkatan</th>
                        <th class="p-3">Akun</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t">
                            <td class="p-3">{{ $item->nama }}</td>
                            <td class="p-3">{{ $item->nim }}</td>
                            <td class="p-3">{{ $item->angkatan }}</td>
                            <td class="p-3">{{ $item->user->email }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-sm {{ $warna[$item->status_verifikasi] }}">
                                    {{ ucfirst($item->status_verifikasi) }}
                                </span>
                            </td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('admin.alumni.edit', $item) }}"
                                   class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>
                                <form method="POST" action="{{ route('admin.alumni.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus data alumni ini? Data pekerjaan dan donasinya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-3 text-gray-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>