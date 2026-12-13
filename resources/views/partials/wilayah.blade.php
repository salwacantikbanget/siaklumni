<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block mb-1 text-sm font-medium">Provinsi</label>
        <select name="{{ $namaProvinsi }}" id="wilayah-provinsi"
                data-awal="{{ $provinsi }}"
                class="w-full border-gray-300 rounded">
            <option value="">-- Pilih provinsi --</option>
        </select>
        @error($namaProvinsi) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block mb-1 text-sm font-medium">Kota / Kabupaten</label>
        <select name="{{ $namaKota }}" id="wilayah-kota" disabled
                data-awal="{{ $kota }}"
                class="w-full border-gray-300 rounded">
            <option value="">-- Pilih kota/kabupaten --</option>
        </select>
        @error($namaKota) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>
<p id="wilayah-status" class="text-xs text-gray-500 -mt-2 mb-4"></p>

<script>
    (function () {
        const BASE = 'https://emsifa.github.io/api-wilayah-indonesia/api';
        const selProv = document.getElementById('wilayah-provinsi');
        const selKota = document.getElementById('wilayah-kota');
        const info = document.getElementById('wilayah-status');

        function isi(select, daftar, placeholder, terpilih) {
            select.innerHTML = '';
            select.add(new Option(placeholder, ''));
            daftar.forEach(function (w) {
                const opt = new Option(w.name, w.name);
                opt.dataset.id = w.id;
                if (terpilih && w.name === terpilih) opt.selected = true;
                select.add(opt);
            });
        }

        // kalau API gagal, pertahankan nilai lama supaya tidak terhapus saat disimpan
        function cadangan(select, nilai) {
            if (nilai) {
                select.add(new Option(nilai, nilai, true, true));
            }
        }

        async function muatKota(idProvinsi, terpilih) {
            if (!idProvinsi) {
                isi(selKota, [], '-- Pilih kota/kabupaten --');
                selKota.disabled = true;
                return;
            }
            info.textContent = 'Memuat kota/kabupaten...';
            try {
                const res = await fetch(BASE + '/regencies/' + idProvinsi + '.json');
                const data = await res.json();
                isi(selKota, data, '-- Pilih kota/kabupaten --', terpilih);
                selKota.disabled = false;
                info.textContent = '';
            } catch (e) {
                cadangan(selKota, terpilih);
                selKota.disabled = false;
                info.textContent = 'Gagal memuat kota/kabupaten. Periksa koneksi internet.';
            }
        }

        async function muatProvinsi() {
            const awalProv = selProv.dataset.awal;
            const awalKota = selKota.dataset.awal;
            info.textContent = 'Memuat provinsi...';
            try {
                const res = await fetch(BASE + '/provinces.json');
                const data = await res.json();
                isi(selProv, data, '-- Pilih provinsi --', awalProv);
                info.textContent = '';
                const terpilih = selProv.selectedOptions[0];
                if (terpilih && terpilih.dataset.id) {
                    muatKota(terpilih.dataset.id, awalKota);
                }
            } catch (e) {
                cadangan(selProv, awalProv);
                cadangan(selKota, awalKota);
                selKota.disabled = false;
                info.textContent = 'Gagal memuat data wilayah. Periksa koneksi internet.';
            }
        }

        selProv.addEventListener('change', function () {
            const opt = selProv.selectedOptions[0];
            muatKota(opt ? opt.dataset.id : '', '');
        });

        muatProvinsi();
    })();
</script>