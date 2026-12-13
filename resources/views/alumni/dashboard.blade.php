<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Alumni</h1>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        @if (! $alumni)
            <div class="p-4 bg-yellow-50 border border-yellow-300 rounded">
                <p class="mb-3">Data alumni kamu belum diisi. Lengkapi dulu supaya tercatat di prodi.</p>
                <a href="{{ route('alumni.profil.edit') }}"
                   class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">Isi Data Diri</a>
            </div>
        @else
            @php
                $warna = [
                    'pending'   => 'bg-yellow-100 text-yellow-800',
                    'disetujui' => 'bg-green-100 text-green-800',
                    'ditolak'   => 'bg-red-100 text-red-800',
                ];
            @endphp

            <div class="p-4 bg-white shadow rounded">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-xl font-semibold">{{ $alumni->nama }}</p>
                        <p class="text-gray-600">NIM {{ $alumni->nim }}</p>
                    </div>
                    <span class="px-3 py-1 rounded text-sm {{ $warna[$alumni->status_verifikasi] }}">
                        {{ ucfirst($alumni->status_verifikasi) }}
                    </span>
                </div>

                <dl class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <dt class="text-sm text-gray-500">Angkatan</dt>
                        <dd>{{ $alumni->angkatan }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Tahun Lulus</dt>
                        <dd>{{ $alumni->tahun_lulus ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">No. HP</dt>
                        <dd>{{ $alumni->no_hp ?? '-' }}</dd>
                    </div>
                </dl>

                @if ($alumni->status_verifikasi === 'pending')
                    <p class="mb-3 text-sm text-gray-600">Data kamu sedang menunggu verifikasi admin.</p>
                @elseif ($alumni->status_verifikasi === 'ditolak')
                    <p class="mb-3 text-sm text-red-700">Data kamu ditolak. Periksa kembali lalu simpan ulang.</p>
                @endif

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('alumni.profil.edit') }}"
                       class="inline-block px-4 py-2 bg-yellow-400 rounded">Ubah Data Diri</a>
                    <a href="{{ route('alumni.pekerjaan.index') }}"
                       class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">Riwayat Pekerjaan</a>
                    <a href="{{ route('alumni.donasi.index') }}"
                       class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">Donasi</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>