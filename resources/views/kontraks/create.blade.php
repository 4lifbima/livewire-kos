<x-layouts::app :title="__('Pembuatan Kontrak')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('kontraks.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Pembuatan Kontrak Sewa</h2>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            <form action="{{ route('kontraks.store') }}" method="POST">
                @csrf
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    
                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Pemilihan Pihak & Kamar</h3>
                    </div>

                    <div>
                        <label for="penghuni_id" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Penghuni</label>
                        <select id="penghuni_id" name="penghuni_id" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="" disabled {{ old('penghuni_id', $selectedPenghuni) ? '' : 'selected' }}>-- Pilih Penghuni Aktif --</option>
                            @foreach($penghunis as $p)
                                <option value="{{ $p->id }}" {{ old('penghuni_id', $selectedPenghuni) == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }} (NIK: {{ $p->nik }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Hanya menampilkan penghuni dengan status aktif. <a href="{{ route('penghunis.create') }}" class="text-blue-600 hover:underline">Tambah baru</a>.</p>
                        @error('penghuni_id') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kamar_id" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Kamar Tujuan</label>
                        <select id="kamar_id" name="kamar_id" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required onchange="updateHarga(this)">
                            <option value="" disabled {{ old('kamar_id', $selectedKamar) ? '' : 'selected' }} data-harga="0">-- Pilih Kamar Kosong --</option>
                            @foreach($kamars as $k)
                                <option value="{{ $k->id }}" data-harga="{{ $k->harga_per_bulan }}" {{ old('kamar_id', $selectedKamar) == $k->id ? 'selected' : '' }}>{{ $k->nomor_kamar }} (Tipe {{ $k->tipe }}) - Cap: {{ $k->kapasitas }} org</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Hanya menampilkan kamar yang tersedia.</p>
                        @error('kamar_id') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Detil Kontrak</h3>
                    </div>

                    <div>
                        <label for="tanggal_mulai" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Mulai Berlaku</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_mulai') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Berakhir Setuju (Perkiraan)</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_selesai') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="harga_sepakatan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Harga Disepakati (Per Bulan)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-neutral-500 dark:text-neutral-400">Rp</div>
                            <input type="number" id="harga_sepakatan" name="harga_sepakatan" value="{{ old('harga_sepakatan') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        </div>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Otomatis terisi dari harga standar kamar. Bisa diubah jika ada diskon.</p>
                        @error('harga_sepakatan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deposit" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Uang Deposit (Bila Ada)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-neutral-500 dark:text-neutral-400">Rp</div>
                            <input type="number" id="deposit" name="deposit" value="{{ old('deposit', 0) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        </div>
                        @error('deposit') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="catatan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Catatan Perjanjian / Kondisi</label>
                    <textarea id="catatan" name="catatan" rows="3" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('catatan') }}</textarea>
                    @error('catatan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Cetak & Simpan Kontrak</button>
            </form>
        </div>
    </div>

    <script>
        function updateHarga(selectElement) {
            var harga = selectElement.options[selectElement.selectedIndex].getAttribute('data-harga');
            if (harga) {
                document.getElementById('harga_sepakatan').value = harga;
            }
        }
        
        // Atur harga di awal jika ada kamar yang sudah terpilih lewat redirect parameter
        window.addEventListener('DOMContentLoaded', (event) => {
            var select = document.getElementById('kamar_id');
            if (select && select.value && !document.getElementById('harga_sepakatan').value) {
                updateHarga(select);
            }
        });
    </script>
</x-layouts::app>
