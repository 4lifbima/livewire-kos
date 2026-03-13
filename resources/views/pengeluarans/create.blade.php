<x-layouts::app :title="__('Tambah Pengeluaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('pengeluarans.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Pencatatan Pengeluaran Baru</h2>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 max-w-3xl">
            <form action="{{ route('pengeluarans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Deskripsi Singkat Pengeluaran</label>
                        <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Contoh: Bayar tagihan token PLN kamar 1-5" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('deskripsi') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="jumlah" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Nominal Dibayarkan (Rp)</label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('jumlah') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Transaksi Bukti Keluar</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Kategori Biaya</label>
                        <ul class="grid w-full gap-4 md:grid-cols-3">
                            <li>
                                <input type="radio" id="kat_listrik" name="kategori" value="listrik" class="hidden peer" {{ old('kategori') == 'listrik' ? 'checked' : '' }} required>
                                <label for="kat_listrik" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">                           
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Listrik (PLN)</div>
                                    </div>
                                </label>
                            </li>
                            <li>
                                <input type="radio" id="kat_air" name="kategori" value="air" class="hidden peer" {{ old('kategori') == 'air' ? 'checked' : '' }}>
                                <label for="kat_air" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Air Jasa/PDAM</div>
                                    </div>
                                </label>
                            </li>
                            <li>
                                <input type="radio" id="kat_internet" name="kategori" value="internet" class="hidden peer" {{ old('kategori') == 'internet' ? 'checked' : '' }}>
                                <label for="kat_internet" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Internet/WiFi</div>
                                    </div>
                                </label>
                            </li>
                            <li>
                                <input type="radio" id="kat_kebersihan" name="kategori" value="kebersihan" class="hidden peer" {{ old('kategori') == 'kebersihan' ? 'checked' : '' }}>
                                <label for="kat_kebersihan" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Kebersihan/Sampah</div>
                                    </div>
                                </label>
                            </li>
                            <li>
                                <input type="radio" id="kat_perbaikan" name="kategori" value="perbaikan" class="hidden peer" {{ old('kategori') == 'perbaikan' ? 'checked' : '' }}>
                                <label for="kat_perbaikan" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Perbaikan/Tukang</div>
                                    </div>
                                </label>
                            </li>
                            <li>
                                <input type="radio" id="kat_lainnya" name="kategori" value="lainnya" class="hidden peer" {{ old('kategori') == 'lainnya' ? 'checked' : '' }}>
                                <label for="kat_lainnya" class="inline-flex items-center justify-between w-full p-3 text-neutral-500 bg-white border border-neutral-200 rounded-lg cursor-pointer dark:hover:text-neutral-300 dark:border-neutral-700 dark:peer-checked:text-blue-500 peer-checked:border-blue-600 peer-checked:text-blue-600 hover:text-neutral-600 hover:bg-neutral-50 dark:text-neutral-400 dark:bg-neutral-800 dark:hover:bg-neutral-700">
                                    <div class="block">
                                        <div class="w-full text-sm font-semibold">Lainnya</div>
                                    </div>
                                </label>
                            </li>
                        </ul>
                        @error('kategori') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="bukti_struk" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Upload Bukti Struk / Nota (Opsional)</label>
                        <input type="file" id="bukti_struk" name="bukti_struk" accept="image/*" class="block w-full text-sm text-neutral-900 border border-neutral-300 rounded-lg cursor-pointer bg-neutral-50 dark:text-neutral-400 focus:outline-none dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400">
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Hanya menerima format gambar JPG/PNG mask. 2MB.</p>
                        @error('bukti_struk') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Catatan / Detail Tambahan</label>
                        <textarea id="keterangan" name="keterangan" rows="3" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('keterangan') }}</textarea>
                        @error('keterangan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan Pencatatan</button>
                    <a href="{{ route('pengeluarans.index') }}" class="text-neutral-600 bg-white border border-neutral-300 focus:outline-none hover:bg-neutral-100 focus:ring-4 focus:ring-neutral-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-neutral-800 dark:text-white dark:border-neutral-600 dark:hover:bg-neutral-700 dark:hover:border-neutral-600 dark:focus:ring-neutral-700">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
