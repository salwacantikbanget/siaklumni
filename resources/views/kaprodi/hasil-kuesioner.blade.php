<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">Hasil Kuesioner Pengguna Lulusan</h1>
            <p class="text-sm text-gray-600">
                Penilaian dari perusahaan terhadap lulusan, skala 1 (kurang sekali) sampai 5 (sangat baik).
            </p>
        </div>

        {{-- ringkasan --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Kuesioner Terisi</p>
                <p class="text-2xl font-bold">{{ $ringkas['jumlah'] }}</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Rata-rata Etika</p>
                <p class="text-2xl font-bold">
                    {{ $ringkas['etika'] !== null ? number_format($ringkas['etika'], 2, ',', '.') : '-' }}
                </p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Rata-rata Keahlian</p>
                <p class="text-2xl font-bold">
                    {{ $ringkas['keahlian'] !== null ? number_format($ringkas['keahlian'], 2, ',', '.') : '-' }}
                </p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Rata-rata Komunikasi</p>
                <p class="text-2xl font-bold">
                    {{ $ringkas['komunikasi'] !== null ? number_format($ringkas['komunikasi'], 2, ',', '.') : '-' }}
                </p>
            </div>
        </div>

        {{-- filter --}}
        <div class="flex flex-wrap gap-2 mb-4">
            <a href="{{ route('kaprodi.hasil-kuesioner') }}"
               class="px-3 py-1 rounded border {{ ! $hanyaSaran ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white' }}">
                Semua ({{ $ringkas['jumlah'] }})
            </a>
            <a href="{{ route('kaprodi.hasil-kuesioner', ['saran' => 1]) }}"
               class="px-3 py-1 rounded border {{ $hanyaSaran ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white' }}">
                Ada saran ({{ $ringkas['adaSaran'] }})
            </a>
        </div>

        {{-- daftar jawaban --}}
        @forelse ($data as $k)
            @php
                $j = $k->jawaban;
                $rata = ($j->nilai_etika + $j->nilai_keahlian + $j->nilai_komunikasi) / 3;
            @endphp

            <div class="mb-4 p-4 bg-white shadow rounded">
                <div class="flex flex-wrap justify-between gap-2 mb-3">
                    <div>
                        <p class="font-semibold">{{ $k->alumni->nama }}</p>
                        <p class="text-sm text-gray-600">{{ $k->perusahaan->nama }}</p>
                    </div>
                    <div class="text-sm text-gray-500 sm:text-right">
                        <p>Diisi oleh: {{ $j->nama_pengisi ?: 'Tidak disebutkan' }}</p>
                        <p>{{ $j->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-3 text-center">
                    <div class="p-2 bg-gray-50 rounded">
                        <p class="text-xs text-gray-500">Etika</p>
                        <p class="font-bold">{{ $j->nilai_etika }} / 5</p>
                    </div>
                    <div class="p-2 bg-gray-50 rounded">
                        <p class="text-xs text-gray-500">Keahlian</p>
                        <p class="font-bold">{{ $j->nilai_keahlian }} / 5</p>
                    </div>
                    <div class="p-2 bg-gray-50 rounded">
                        <p class="text-xs text-gray-500">Komunikasi</p>
                        <p class="font-bold">{{ $j->nilai_komunikasi }} / 5</p>
                    </div>
                    <div class="p-2 bg-indigo-50 rounded">
                        <p class="text-xs text-gray-500">Rata-rata</p>
                        <p class="font-bold">{{ number_format($rata, 2, ',', '.') }}</p>
                    </div>
                </div>

                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="text-xs text-gray-500 mb-1">Saran untuk program studi</p>
                    <p class="whitespace-pre-line">{{ $j->saran ?: 'Tidak ada saran.' }}</p>
                </div>
            </div>
        @empty
            <div class="p-4 bg-white shadow rounded text-gray-500">
                @if ($hanyaSaran)
                    Belum ada jawaban yang berisi saran.
                @else
                    Belum ada kuesioner yang diisi perusahaan.
                @endif
            </div>
        @endforelse
    </div>
</x-app-layout>