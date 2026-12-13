<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-1">Dashboard Admin</h1>
        <p class="text-sm text-gray-600 mb-6">Ringkasan data dan pekerjaan yang perlu ditindaklanjuti.</p>

        {{-- yang perlu ditindaklanjuti --}}
        @if ($alumniPending > 0)
            <a href="{{ route('admin.alumni.index', ['status' => 'pending']) }}"
               class="block mb-6 p-4 bg-yellow-50 border border-yellow-300 rounded hover:bg-yellow-100">
                <strong>{{ $alumniPending }}</strong> data alumni menunggu verifikasi.
                <span class="underline">Periksa sekarang</span>
            </a>
        @else
            <div class="mb-6 p-4 bg-green-50 border border-green-300 rounded">
                Semua data alumni sudah diverifikasi.
            </div>
        @endif

        {{-- kartu ringkasan --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Total Alumni</p>
                <p class="text-2xl font-bold">{{ $totalAlumni }}</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Perusahaan</p>
                <p class="text-2xl font-bold">{{ $totalPerusahaan }}</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Data Pekerjaan</p>
                <p class="text-2xl font-bold">{{ $totalPekerjaan }}</p>
            </div>
            <div class="p-4 bg-white shadow rounded">
                <p class="text-sm text-gray-500">Akun Pengguna</p>
                <p class="text-2xl font-bold">{{ $totalAkun }}</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mb-6">
            <div class="p-4 bg-white shadow rounded">
                <h2 class="font-semibold mb-3">Status Kuesioner</h2>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="p-3 bg-gray-100 rounded">
                        <p class="text-xl font-bold">{{ $statusKuesioner['belum_diisi'] ?? 0 }}</p>
                        <p class="text-xs text-gray-600">Belum dikirim</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded">
                        <p class="text-xl font-bold">{{ $statusKuesioner['terkirim'] ?? 0 }}</p>
                        <p class="text-xs text-gray-600">Terkirim</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded">
                        <p class="text-xl font-bold">{{ $statusKuesioner['sudah_diisi'] ?? 0 }}</p>
                        <p class="text-xs text-gray-600">Sudah diisi</p>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-white shadow rounded">
                <h2 class="font-semibold mb-3">Total Donasi Alumni</h2>
                <p class="text-2xl font-bold">Rp {{ number_format($donasiTotal, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- pintasan ke modul --}}
        <h2 class="font-semibold mb-3">Kelola Data</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.alumni.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Data Alumni</a>
            <a href="{{ route('admin.perusahaan.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Perusahaan</a>
            <a href="{{ route('admin.kuesioner.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Kuesioner</a>
            <a href="{{ route('admin.informasi-prodi.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Informasi Prodi</a>
            <a href="{{ route('admin.akun.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Akun Pengguna</a>
           <a href="{{ route('admin.pekerjaan.index') }}"
               class="px-4 py-2 bg-gray-700 text-white rounded">Lihat Data Pekerjaan</a>
            <a href="{{ route('admin.donasi.index') }}"
               class="px-4 py-2 bg-gray-700 text-white rounded">Lihat Data Donasi</a>
            <a href="{{ route('kaprodi.dashboard') }}"
               class="px-4 py-2 bg-green-600 text-white rounded">Rekap Akreditasi</a>
        </div>
    </div>
</x-app-layout>