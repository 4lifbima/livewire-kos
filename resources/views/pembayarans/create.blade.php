<x-layouts::app :title="__('Buat Tagihan')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('pembayarans.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Penerbitan Tagihan Pembayaran</h2>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            <form action="{{ route('pembayarans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    
                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Pilih Sumber Tagihan Kontrak</h3>
                    </div>

                    <div class="md:col-span-2">
                        <label for="kontrak_id" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Relasi Kontrak Aktif</label>
                        <select id="kontrak_id" name="kontrak_id" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required onchange="setupKontrakData(this)">
                            <option value="" disabled {{ old('kontrak_id', $selectedKontrak ? $selectedKontrak->id : null) ? '' : 'selected' }}>-- Pilih Kontrak --</option>
                            @foreach($kontraks as $k)
                                <option value="{{ $k->id }}" data-harga="{{ $k->harga_sepakatan }}" {{ old('kontrak_id', $selectedKontrak ? $selectedKontrak->id : null) == $k->id ? 'selected' : '' }}>
                                    Kmr {{ $k->kamar->nomor_kamar }} - {{ $k->penghuni->nama_lengkap }} (Sewa: Rp {{ number_format($k->harga_sepakatan, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Pilih kontrak untuk otomatis mengikat identitas Penghuni dan Kamar pada invoice ini.</p>
                        @error('kontrak_id') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Bulan Penagihan</h3>
                    </div>

                    <div>
                        <label for="bulan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Bulan Tagihan</label>
                        <select id="bulan" name="bulan" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            @for($i=1; $i<=12; $i++)
                                <option value="{{ $i }}" {{ old('bulan', date('n')) == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                            @endfor
                        </select>
                        @error('bulan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tahun" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tahun Tagihan</label>
                        <input type="number" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tahun') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Keuangan & Status</h3>
                    </div>

                    <div>
                        <label for="jumlah_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tagihan Pokok Sewa (Rp)</label>
                        <input type="number" id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('jumlah_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="denda" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tambahan Denda / Penalti (Opsional) (Rp)</label>
                        <input type="number" id="denda" name="denda" value="{{ old('denda', 0) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('denda') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal_jatuh_tempo" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Jatuh Tempo Pemalsuan</label>
                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_jatuh_tempo') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Status Pembayaran</label>
                        <select id="status" name="status" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="belum_lunas" {{ old('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas / Baru Tagihan</option>
                            <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas / Sudah Dibayar</option>
                            <option value="terlambat" {{ old('status') == 'terlambat' ? 'selected' : '' }}>Terlambat Menunggak</option>
                        </select>
                        @error('status') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Detail Realisasi (Bila Lunas)</h3>
                    </div>

                    <div>
                        <label for="tanggal_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Dilunasi (Optional)</label>
                        <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('tanggal_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="metode_pembayaran" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Metode Transfer/Kesepakatan</label>
                        <select id="metode_pembayaran" name="metode_pembayaran" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="" selected>Belum dibayar/Tidak Tahu</option>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                            <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet / Qris</option>
                        </select>
                        @error('metode_pembayaran') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="bukti_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Upload Bukti Transfer struk (Opsional)</label>
                    <input type="file" id="bukti_bayar" name="bukti_bayar" class="block w-full text-sm text-neutral-900 border border-neutral-300 rounded-lg cursor-pointer bg-neutral-50 dark:text-neutral-400 focus:outline-none dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400">
                    @error('bukti_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label for="keterangan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Catatan / Keterangan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" rows="3" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Cetak & Publish Invoice</button>
            </form>
        </div>
    </div>

    <script>
        function setupKontrakData(selectElement) {
            var harga = selectElement.options[selectElement.selectedIndex].getAttribute('data-harga');
            if (harga) {
                document.getElementById('jumlah_bayar').value = harga;
            }
        }
        
        window.addEventListener('DOMContentLoaded', (event) => {
            var select = document.getElementById('kontrak_id');
            if (select && select.value && !document.getElementById('jumlah_bayar').value) {
                setupKontrakData(select);
            }
        });
    </script>
</x-layouts::app>
