<x-layouts::app :title="__('Kontrak Anda')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Riwayat Sewa Kamar Kos Saya</h2>
        </div>

        <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            @if($kontraks->isEmpty())
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <div class="w-20 h-20 mb-4 rounded-full bg-neutral-100 dark:bg-neutral-700/50 flex items-center justify-center text-neutral-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-neutral-900 dark:text-white">Belum Ada Riwayat Sewa</h3>
                    <p class="text-sm text-neutral-500 mt-1 max-w-sm">Anda saat ini tercatat belum pernah memiliki perjanjian sewa kamar. Hubungi Admin apabila ini ada kesalahan.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($kontraks as $kontrak)
                        <div class="border {{ $kontrak->status == 'aktif' ? 'border-blue-300 dark:border-blue-700 bg-blue-50/30' : 'border-neutral-200 dark:border-neutral-700 bg-white' }} dark:bg-neutral-800/80 rounded-xl overflow-hidden transition hover:shadow-md">
                            <div class="{{ $kontrak->status == 'aktif' ? 'bg-blue-600' : 'bg-neutral-600 dark:bg-neutral-700' }} p-4 text-white">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-xs uppercase tracking-wider opacity-80 mb-1">KAMAR DISEWA</p>
                                        <h3 class="text-2xl font-bold">{{ $kontrak->kamar->nomor_kamar }} <span class="text-sm font-normal opacity-90">{{ $kontrak->kamar->tipe }}</span></h3>
                                    </div>
                                    @if($kontrak->status == 'aktif')
                                        <span class="bg-blue-400 text-white text-xs font-bold px-2 py-1 rounded shadow-sm">AKTIF</span>
                                    @else
                                        <span class="bg-black/30 text-white text-xs font-medium px-2 py-1 rounded">SELESAI</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-4 space-y-3">
                                <div>
                                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Periode Perjanjian</p>
                                    <p class="text-sm font-medium text-neutral-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($kontrak->tanggal_mulai)->format('d/m/Y') }} 
                                        &rarr; 
                                        {{ \Carbon\Carbon::parse($kontrak->tanggal_selesai)->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Total Harga Sewa Bulanan</p>
                                    <p class="text-lg font-bold text-neutral-900 dark:text-white">Rp {{ number_format($kontrak->harga_sepakatan, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="border-t border-neutral-100 dark:border-neutral-700 p-3 bg-neutral-50/50 dark:bg-neutral-900/30">
                                <a href="{{ route('my-tagihan') }}?kontrak={{ $kontrak->id }}" class="text-sm block text-center text-blue-600 hover:text-blue-800 hover:underline font-medium dark:text-blue-400 dark:hover:text-blue-300">Lihat Semua Tagihan Kamar Ini</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
