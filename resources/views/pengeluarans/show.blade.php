<x-layouts::app :title="__('Detail Pengeluaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-4 flex-wrap gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('pengeluarans.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Informasi Rinci Pengeluaran</h2>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('pengeluarans.edit', $pengeluaran) }}" class="px-4 py-2 border border-neutral-300 dark:border-neutral-600 shadow-sm text-neutral-700 dark:text-neutral-300 bg-white dark:bg-neutral-800 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-700 transition">Edit Data</a>
                <form action="{{ route('pengeluarans.destroy', $pengeluaran) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen data pengeluaran operasional ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white shadow-sm rounded-lg hover:bg-red-700 transition">Hapus Pencatatan</button>
                </form>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 mt-2">
            <!-- Informasi Teks -->
            <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800 flex flex-col">
                @php 
                    $kategoriColors = [
                        'listrik' => 'bg-yellow-500',
                        'air' => 'bg-blue-500',
                        'internet' => 'bg-indigo-500',
                        'kebersihan' => 'bg-green-500',
                        'perbaikan' => 'bg-red-500',
                        'lainnya' => 'bg-gray-500',
                    ];
                    $bgTop = $kategoriColors[$pengeluaran->kategori] ?? 'bg-neutral-500';
                @endphp
                <div class="{{ $bgTop }} p-6 text-white text-center">
                    <p class="text-white/80 uppercase tracking-widest text-xs font-bold mb-2">PENGELUARAN {{ $pengeluaran->kategori }}</p>
                    <h3 class="text-4xl font-black mb-1 tracking-tight">Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</h3>
                    <p class="text-white/90 font-medium">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->translatedFormat('d F Y') }}</p>
                </div>
                
                <div class="p-6 flex-1 flex flex-col">
                    <h4 class="font-bold text-gray-900 dark:text-white mb-4 text-lg border-b border-gray-200 dark:border-gray-700 pb-2">Deskripsi Transaksi</h4>
                    <p class="text-gray-700 dark:text-gray-300 text-base mb-6">{{ $pengeluaran->deskripsi }}</p>

                    <h4 class="font-bold text-gray-900 dark:text-white mb-2 text-sm border-b border-gray-200 dark:border-gray-700 pb-2">Catatan Tambahan</h4>
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg flex-1 border border-gray-100 dark:border-gray-700 text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ $pengeluaran->keterangan ?: 'Tidak ada teks catatan tambahan yang ditulis saat proses entri data.' }}</div>
                    
                    <div class="mt-4 text-xs text-gray-400 flex justify-between">
                        <span>Diinput pada: {{ $pengeluaran->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Bagian File/Gambar Struk -->
            <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800 p-6 flex flex-col h-full">
                <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4 dark:text-white">Dokumen Bukti Struk / Nota</h3>
                
                <div class="flex-1 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900/30 flex items-center justify-center p-2 min-h-[300px]">
                    @if($pengeluaran->bukti_struk)
                        <div class="w-full text-center">
                            <img src="{{ Storage::url($pengeluaran->bukti_struk) }}" alt="Bukti Struk Pengeluaran" class="rounded max-h-80 mx-auto object-contain shadow-sm border border-gray-200 dark:border-gray-700">
                            <a href="{{ Storage::url($pengeluaran->bukti_struk) }}" target="_blank" class="inline-block mt-4 text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">Buka Gambar Resolusi Penuh</a>
                        </div>
                    @else
                        <div class="text-center text-gray-400 dark:text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p>Admin tidak mengunggah file foto bukti untuk transaksi ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
