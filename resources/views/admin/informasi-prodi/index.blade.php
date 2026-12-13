<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Informasi Prodi</h1>
            <a href="{{ route('admin.informasi-prodi.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

    <div class="overflow-x-auto">
        <table class="w-full bg-white shadow rounded text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr class="border-t">
                        <td class="p-3">{{ $item->judul }}</td>
                        <td class="p-3">{{ ucfirst($item->jenis) }}</td>
                       <td class="p-3">
                         <div class="flex gap-2">
                            <a href="{{ route('admin.informasi-prodi.edit', $item) }}"
                               class="px-3 py-1 bg-yellow-400 rounded">Ubah</a>
                            <form method="POST"
                                  action="{{ route('admin.informasi-prodi.destroy', $item) }}"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-3 text-gray-500">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</x-app-layout>