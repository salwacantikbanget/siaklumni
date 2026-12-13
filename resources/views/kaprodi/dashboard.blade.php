<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold">Dashboard Kaprodi</h1>
                <p class="text-sm text-gray-600">
                    Rekap alumni yang sudah diverifikasi admin, sebagai bahan akreditasi.
                </p>

                            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kaprodi.hasil-kuesioner') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded">Lihat Hasil Kuesioner</a>
                <a href="{{ route('kaprodi.rekap.unduh') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded">Unduh Rekap (CSV)</a>
            </div>

        {{-- kartu ringkasan --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Alumni Terverifikasi</p>
                <p class="text-2xl font-bold">{{ $totalAlumni }}</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Alumni Terlacak</p>
                <p class="text-2xl font-bold">{{ $terlacak }}
                    <span class="text-base font-normal text-gray-500">({{ number_format($persenTerlacak, 1, ',', '.') }}%)</span>
                </p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Rata-rata Masa Tunggu</p>
                <p class="text-2xl font-bold">
                    {{ $rataMasaTunggu !== null ? number_format($rataMasaTunggu, 1, ',', '.') . ' bln' : '-' }}
                </p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Total Donasi ({{ $donasiJumlah }} donasi)</p>
                <p class="text-2xl font-bold">Rp {{ number_format($donasiTotal, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mb-6">
            {{-- kesesuaian bidang --}}
            <div class="p-4 bg-white shadow rounded">
                <h2 class="font-semibold mb-3">Kesesuaian Pekerjaan dengan Bidang Studi</h2>

                @if ($totalPekerjaan === 0)
                    <p class="text-sm text-gray-500">Belum ada data pekerjaan.</p>
                @else
                    @foreach (['sesuai' => 'Sesuai', 'cukup_sesuai' => 'Cukup sesuai', 'tidak_sesuai' => 'Tidak sesuai'] as $kunci => $label)
                        @php
                            $n = $kesesuaian[$kunci] ?? 0;
                            $persen = round($n / $totalPekerjaan * 100, 1);
                        @endphp
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>{{ $label }}</span>
                                <span>{{ $n }} ({{ number_format($persen, 1, ',', '.') }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                               <div class="bg-indigo-600 h-2 rounded" @style(["width: {$persen}%"])></div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- penilaian perusahaan --}}
            <div class="p-4 bg-white shadow rounded">
                <h2 class="font-semibold mb-1">Penilaian Pengguna Lulusan</h2>
                <p class="text-xs text-gray-500 mb-3">Rata-rata skala 1 sampai 5 dari {{ $nilai['jumlah'] }} kuesioner yang sudah diisi.</p>

                @if ($nilai['jumlah'] === 0)
                    <p class="text-sm text-gray-500">Belum ada kuesioner yang diisi perusahaan.</p>
                @else
                    @foreach (['etika' => 'Etika dan integritas', 'keahlian' => 'Keahlian bidang', 'komunikasi' => 'Komunikasi'] as $kunci => $label)
                        @php $rata = $nilai[$kunci]; @endphp
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>{{ $label }}</span>
                                <span>{{ number_format($rata, 2, ',', '.') }} / 5</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                                <div class="bg-indigo-600 h-2 rounded" @style(["width: {$persen}%"])></div>
                        </div>
                    @endforeach
                @endif

                <div class="mt-4 pt-3 border-t text-sm text-gray-600">
                    Status kuesioner:
                    belum dikirim <strong>{{ $statusKuesioner['belum_diisi'] ?? 0 }}</strong>,
                    terkirim <strong>{{ $statusKuesioner['terkirim'] ?? 0 }}</strong>,
                    sudah diisi <strong>{{ $statusKuesioner['sudah_diisi'] ?? 0 }}</strong>
                </div>
            </div>
        </div>

        {{-- rekap per angkatan --}}
        <div class="p-4 bg-white shadow rounded">
            <h2 class="font-semibold mb-3">Rekap per Angkatan</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Angkatan</th>
                            <th class="p-3">Jumlah Alumni</th>
                            <th class="p-3">Terlacak (bekerja)</th>
                            <th class="p-3">% Terlacak</th>
                            <th class="p-3">Rata-rata Masa Tunggu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perAngkatan as $angkatan => $r)
                            <tr class="border-t">
                                <td class="p-3">{{ $angkatan }}</td>
                                <td class="p-3">{{ $r['jumlah'] }}</td>
                                <td class="p-3">{{ $r['bekerja'] }}</td>
                                <td class="p-3">{{ number_format($r['persen'], 1, ',', '.') }}%</td>
                                <td class="p-3">
                                    {{ $r['masa_tunggu'] !== null ? number_format($r['masa_tunggu'], 1, ',', '.') . ' bulan' : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-3 text-gray-500">Belum ada alumni yang disetujui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>