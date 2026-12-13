<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Buat Kuesioner</h1>

        <form method="POST" action="{{ route('admin.kuesioner.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Pilih Alumni dan Pekerjaannya</label>
                <select name="pekerjaan_id" class="w-full border-gray-300 rounded">
                    <option value="">-- Pilih --</option>
                    @foreach ($pekerjaan as $p)
                        <option value="{{ $p->id }}" @selected(old('pekerjaan_id') == $p->id)>
                            {{ $p->alumni->nama }} - {{ $p->jabatan }} di {{ $p->perusahaan->nama }}
                        </option>
                    @endforeach
                </select>
                @error('pekerjaan_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

                @if ($pekerjaan->isEmpty())
                    <p class="text-sm text-gray-500 mt-1">
                        Belum ada data pekerjaan alumni. Alumni perlu mengisi riwayat pekerjaannya dulu.
                    </p>
                @endif
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Buat Kuesioner</button>
                <a href="{{ route('admin.kuesioner.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>