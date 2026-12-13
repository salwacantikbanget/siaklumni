<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Kuesioner Pengguna Lulusan</h1>
            <a href="{{ route('admin.kuesioner.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Buat Kuesioner</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        @php
            $warna = [
                'belum_diisi' => 'bg-gray-100 text-gray-800',
                'terkirim'    => 'bg-yellow-100 text-yellow-800',
                'sudah_diisi' => 'bg-green-100 text-green-800',
            ];
            $label = [
                'belum_diisi' => 'Belum dikirim',
                'terkirim'    => 'Terkirim',
                'sudah_diisi' => 'Sudah diisi',
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Alumni</th>
                        <th class="p-3">Perusahaan</th>
                        <th class="p-3">Kirim ke</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Tautan</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="border-t align-top">
                            <td class="p-3">{{ $item->alumni->nama }}</td>
                            <td class="p-3">{{ $item->perusahaan->nama }}</td>
                            <td class="p-3 text-sm">
                                {{ $item->perusahaan->nama_pimpinan }}<br>
                                <span class="text-gray-500">{{ $item->perusahaan->kontak_pimpinan }}</span>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-sm {{ $warna[$item->status] }}">
                                    {{ $label[$item->status] }}
                                </span>
                                @if ($item->dikirim_pada)
                                    <p class="text-xs text-gray-500 mt-1">{{ $item->dikirim_pada->format('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                            <td class="p-3">
                                <input type="text" readonly value="{{ url('/kuesioner/' . $item->token) }}"
                                       id="tautan-{{ $item->id }}"
                                       class="w-48 text-xs border-gray-300 rounded">
                               <button type="button" data-target="tautan-{{ $item->id }}"
                                   class="tombol-salin mt-1 px-2 py-1 text-sm bg-gray-200 rounded">Salin</button>
                            </td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    @if ($item->status !== 'sudah_diisi')
                                        <form method="POST" action="{{ route('admin.kuesioner.kirim', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="px-3 py-1 bg-yellow-400 rounded">Tandai Terkirim</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.kuesioner.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus kuesioner ini? Jawaban perusahaan (jika ada) ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-3 text-gray-500">Belum ada kuesioner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

   <script>
    document.querySelectorAll('.tombol-salin').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const kolom = document.getElementById(tombol.dataset.target);
            navigator.clipboard.writeText(kolom.value);
            alert('Tautan disalin.');
        });
    });
</script>
</x-app-layout>