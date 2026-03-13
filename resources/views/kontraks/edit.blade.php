<x-layouts::app :title="__('Edit Kontrak')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('kontraks.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Evaluasi / Edit Kontrak Data</h2>
            </div>
            
            <form action="{{ route('kontraks.terminate', $kontrak) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="alasan" value="bermasalah">
                <input type="hidden" name="catatan" value="Kontrak dihentikan karena bermasalah/pelanggaran.">
                <button type="submit" onclick="return confirm('Peringatan: Aksi ini akan menghentikan kontrak dan menandainya sebagai BERMASALAH.')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Hentikan (Force Terminate)</button>
            </form>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg text-sm text-yellow-800 dark:text-yellow-400">
                Data pihak penyewa (Penghuni) dan ruangan (Kamar) tidak dapat diubah di halaman ini. Jika penyewa pindah kamar, mohon hentikan kontrak ini dan buatkan kontrak sewa baru.
            </div>

            <form action="{{ route('kontraks.update', $kontrak) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-neutral-500 dark:text-neutral-400">Penghuni Terikat</label>
                        <input type="text" value="{{ $kontrak->penghuni->nama_lengkap }} (NIK: {{ $kontrak->penghuni->nik }})" class="bg-neutral-100 border border-neutral-300 text-neutral-500 text-sm rounded-lg block w-full p-2.5 dark:bg-neutral-700/50 dark:border-neutral-600 dark:text-neutral-400" disabled>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-neutral-500 dark:text-neutral-400">Kamar Diisi</label>
                        <input type="text" value="Kamar {{ $kontrak->kamar->nomor_kamar }} - {{ $kontrak->kamar->tipe }}" class="bg-neutral-100 border border-neutral-300 text-neutral-500 text-sm rounded-lg block w-full p-2.5 dark:bg-neutral-700/50 dark:border-neutral-600 dark:text-neutral-400" disabled>
                    </div>
                </div>

                <div class="grid gap-6 mb-6 md:grid-cols-2 border-t border-neutral-200 dark:border-neutral-700 pt-6">
                    <div>
                        <label for="tanggal_mulai" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Mulai Berjalan</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($kontrak->tanggal_mulai)->format('Y-m-d')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_mulai') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tanggal Berakhir Setuju</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($kontrak->tanggal_selesai)->format('Y-m-d')) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('tanggal_selesai') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="harga_sepakatan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Harga Sewa Bulanan Diperbarui (Rp)</label>
                        <input type="number" id="harga_sepakatan" name="harga_sepakatan" value="{{ old('harga_sepakatan', $kontrak->harga_sepakatan) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('harga_sepakatan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deposit" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Uang Deposit Ditahan (Rp)</label>
                        <input type="number" id="deposit" name="deposit" value="{{ old('deposit', $kontrak->deposit) }}" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                        @error('deposit') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="status" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Status Aktif Perjanjian</label>
                        <select id="status" name="status" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="aktif" {{ old('status', $kontrak->status) == 'aktif' ? 'selected' : '' }}>Aktif Berjalan</option>
                            <option value="selesai" {{ old('status', $kontrak->status) == 'selesai' ? 'selected' : '' }}>Selesai / Tuntas</option>
                            <option value="bermasalah" {{ old('status', $kontrak->status) == 'bermasalah' ? 'selected' : '' }}>Bermasalah Terpaksa Henti</option>
                        </select>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Merubah menjadi 'Selesai' atau 'Bermasalah' akan otomatis membuat Kamar kembali 'Tersedia'.</p>
                        @error('status') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-6 border-t border-neutral-200 dark:border-neutral-700 pt-6">
                    <label for="catatan" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white">Tambahan Catatan Log (Append Info Baru)</label>
                    <textarea id="catatan" name="catatan" rows="3" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('catatan', $kontrak->catatan) }}</textarea>
                    @error('catatan') <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Terapkan Perubahan Kontrak</button>
            </form>
        </div>
    </div>
</x-layouts::app>
