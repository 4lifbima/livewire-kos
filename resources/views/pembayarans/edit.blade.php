<x-layouts::app :title="__('Edit Pembayaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('pembayarans.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Evaluasi Pembayaran Invoice: {{ $pembayaran->no_invoice }}</h2>
            </div>
            
            <a href="{{ route('pembayarans.invoice', $pembayaran) }}" target="_blank" class="px-4 py-2 bg-neutral-900 text-white dark:bg-neutral-100 dark:text-neutral-900 shadow-sm rounded-lg hover:bg-neutral-800 dark:hover:bg-neutral-200 transition">Lihat & Cetak Invoice</a>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            <div class="mb-6 mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 border-b border-neutral-200 dark:border-neutral-700 pb-4">
                <div>
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Penghuni / Kamar</p>
                    <p class="font-bold text-neutral-900 dark:text-white">{{ $pembayaran->penghuni->nama_lengkap }} ({{ $pembayaran->kamar->nomor_kamar }})</p>
                </div>
                <div>
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Periode Tagihan</p>
                    <p class="font-bold text-neutral-900 dark:text-white">{{ date('F', mktime(0, 0, 0, $pembayaran->bulan, 1)) }} {{ $pembayaran->tahun }}</p>
                </div>
                <div>
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Total Akhir</p>
                    <p class="font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</p>
                </div>
            </div>

            <form action="{{ route('pembayarans.update', $pembayaran) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Keuangan & Status</h3>
                    </div>

                    <div>
                        <label for="jumlah_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tagihan Pokok Sewa (Rp)</label>
                        <input type="number" id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('jumlah_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="denda" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tambahan Denda / Penalti (Rp)</label>
                        <input type="number" id="denda" name="denda" value="{{ old('denda', $pembayaran->denda) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('denda') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal_jatuh_tempo" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Jatuh Tempo</label>
                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('Y-m-d')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_jatuh_tempo') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Status Pembayaran</label>
                        <select id="status" name="status" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="belum_lunas" {{ old('status', $pembayaran->status) == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas / Baru Tagihan</option>
                            <option value="lunas" {{ old('status', $pembayaran->status) == 'lunas' ? 'selected' : '' }}>Lunas / Sudah Dibayar</option>
                            <option value="terlambat" {{ old('status', $pembayaran->status) == 'terlambat' ? 'selected' : '' }}>Terlambat Menunggak</option>
                        </select>
                        @error('status') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 border-b border-neutral-200 dark:border-neutral-700 pb-2 mt-4">
                        <h3 class="text-lg font-medium text-neutral-900 dark:text-white">Detail Realisasi (Bila sudah lunas)</h3>
                    </div>

                    <div>
                        <label for="tanggal_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Dilunasi</label>
                        <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('Y-m-d') : '') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('tanggal_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="metode_pembayaran" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Metode Transfer/Kesepakatan</label>
                        <select id="metode_pembayaran" name="metode_pembayaran" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="" {{ empty(old('metode_pembayaran', $pembayaran->metode_pembayaran)) ? 'selected' : '' }}>Belum dibayar/Tidak Tahu</option>
                            <option value="Tunai" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'Tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                            <option value="Transfer Bank" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="E-Wallet" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'E-Wallet' ? 'selected' : '' }}>E-Wallet / Qris</option>
                        </select>
                        @error('metode_pembayaran') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label for="bukti_bayar" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Upload Bukti transfer struk (Opsional)</label>
                        @if($pembayaran->bukti_bayar)
                        <div class="mb-2 text-xs text-neutral-500 dark:text-neutral-400">Bukti bayar saat ini: <a href="{{ Storage::url($pembayaran->bukti_bayar) }}" target="_blank" class="text-blue-600 hover:underline dark:text-blue-400">Lihat File</a></div>
                        @else
                        <div class="mb-2 text-xs text-red-500 dark:text-red-400">Belum ada file bukti bayar</div>
                        @endif
                        <input type="file" id="bukti_bayar" name="bukti_bayar" class="block w-full text-sm text-neutral-900 border border-neutral-300 rounded-lg cursor-pointer bg-neutral-50 dark:text-neutral-400 focus:outline-none dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400">
                        @error('bukti_bayar') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Catatan / Keterangan Tambahan</label>
                        <textarea id="keterangan" name="keterangan" rows="3" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('keterangan', $pembayaran->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan Status Pembayaran</button>
            </form>
        </div>
    </div>
</x-layouts::app>
