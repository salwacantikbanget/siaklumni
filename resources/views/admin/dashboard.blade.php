<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.alumni.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Data Alumni</a>
            <a href="{{ route('admin.perusahaan.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Perusahaan</a>
            <a href="{{ route('admin.kuesioner.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Kuesioner</a>
            <a href="{{ route('admin.informasi-prodi.index') }}"
                        <a href="{{ route('admin.akun.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Akun Pengguna</a>
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Informasi Prodi</a>
        </div>
    </div>
</x-app-layout>