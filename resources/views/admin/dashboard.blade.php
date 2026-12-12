<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.informasi-prodi.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Informasi Prodi</a>
            <a href="{{ route('admin.perusahaan.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded">Kelola Perusahaan</a>
        </div>
    </div>
</x-app-layout>