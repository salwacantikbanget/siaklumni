<x-guest-layout>
    <h1 class="text-xl font-bold mb-1">Penilaian Pengguna Lulusan</h1>
    <p class="text-sm text-gray-600 mb-4">Program Studi Pendidikan Ilmu Komputer</p>

    @if ($kuesioner->status === 'sudah_diisi')
        <div class="p-4 bg-green-100 text-green-800 rounded">
            @if (session('success'))
                {{ session('success') }}
            @else
                Kuesioner ini sudah diisi. Terima kasih atas partisipasi Anda.
            @endif
        </div>
    @else
        <div class="mb-4 p-3 bg-gray-100 rounded text-sm">
            Mohon berikan penilaian untuk lulusan kami:<br>
            <strong>{{ $kuesioner->alumni->nama }}</strong><br>
            yang bekerja di <strong>{{ $kuesioner->perusahaan->nama }}</strong>.
        </div>

        <form method="POST" action="{{ route('kuesioner.publik.kirim', $kuesioner->token) }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Pengisi (opsional)</label>
                <input type="text" name="nama_pengisi" value="{{ old('nama_pengisi') }}"
                       class="w-full border-gray-300 rounded">
                @error('nama_pengisi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <p class="text-xs text-gray-500 mb-3">Skala: 1 = Kurang sekali, 5 = Sangat baik</p>

            @foreach ([
                'nilai_etika'      => 'Etika dan integritas',
                'nilai_keahlian'   => 'Keahlian di bidang pekerjaan',
                'nilai_komunikasi' => 'Kemampuan komunikasi',
            ] as $nama => $label)
                <div class="mb-4">
                    <p class="font-medium mb-1">{{ $label }}</p>
                    <div class="flex gap-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center text-sm">
                                <input type="radio" name="{{ $nama }}" value="{{ $i }}"
                                       @checked(old($nama) == $i)>
                                <span>{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                    @error($nama) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div class="mb-4">
                <label class="block mb-1 font-medium">Saran untuk Program Studi</label>
                <textarea name="saran" rows="4" class="w-full border-gray-300 rounded">{{ old('saran') }}</textarea>
                @error('saran') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Kirim Penilaian</button>
        </form>
    @endif
</x-guest-layout>