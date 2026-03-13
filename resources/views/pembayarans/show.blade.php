<x-layouts::app :title="__('Detail Invoice Pembayaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="javascript:history.back()" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Evaluasi Pembayaran Invoice: {{ $pembayaran->no_invoice }}</h2>
            </div>
            
            <div class="flex gap-2">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('pembayarans.edit', $pembayaran) }}" class="px-3 py-2 border border-neutral-300 dark:border-neutral-600 shadow-sm text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-700 transition font-medium">Edit Rekaman Bayar</a>
                @endif
                <a href="{{ route('pembayarans.invoice', $pembayaran) }}" target="_blank" class="px-4 py-2 bg-neutral-900 text-white dark:bg-neutral-100 dark:text-neutral-900 shadow-sm rounded-lg hover:bg-neutral-800 dark:hover:bg-neutral-200 transition font-medium text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">
                      <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                      <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                    </svg>
                    Buka File Invoice
                </a>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div class="lg:col-span-1 border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800 pb-4">
                <div class="p-6 text-center border-b border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900/50">
                    <p class="text-sm font-semibold text-neutral-500 dark:text-neutral-400 tracking-wider mb-2">STATUS PEMBAYARAN</p>
                    @if($pembayaran->status == 'lunas')
                        <div class="w-full bg-green-100 text-green-800 text-lg font-bold py-3 rounded-lg dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">SUDAH LUNAS</div>
                    @elseif($pembayaran->status == 'belum_lunas')
                        <div class="w-full bg-yellow-100 text-yellow-800 text-lg font-bold py-3 rounded-lg dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 dark:text-yellow-400">BELUM LUNAS</div>
                    @else
                        <div class="w-full bg-red-100 text-red-800 text-lg font-bold py-3 rounded-lg dark:bg-red-900/30 border border-red-200 dark:border-red-800 dark:text-red-400">TERLAMBAT / MENUNGGAK</div>
                    @endif
                </div>
                
                <div class="px-6 pt-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-xs font-semibold tracking-wide text-neutral-500 uppercase dark:text-neutral-400">Ditagihkan Kepada</dt>
                            <dd class="mt-1 flex flex-col items-start gap-1">
                                <span class="font-medium text-neutral-900 dark:text-white">{{ $pembayaran->penghuni->nama_lengkap }}</span>
                                <span class="bg-neutral-100 text-neutral-800 text-xs font-medium px-2 py-0.5 rounded border border-neutral-200 dark:bg-neutral-700 dark:border-neutral-600 dark:text-neutral-300">Kamar {{ $pembayaran->kamar->nomor_kamar }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold tracking-wide text-neutral-500 uppercase dark:text-neutral-400">Periode Tagihan</dt>
                            <dd class="mt-1 font-medium text-neutral-900 dark:text-white text-lg">{{ date('F', mktime(0, 0, 0, $pembayaran->bulan, 1)) }} {{ $pembayaran->tahun }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold tracking-wide text-neutral-500 uppercase dark:text-neutral-400">Jatuh Tempo</dt>
                            <dd class="mt-1 font-medium text-red-600 dark:text-red-400">{{ \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('d F Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800 p-6 flex flex-col">
                <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-6 dark:text-white">Rincian Pembayaran</h3>
                
                <div class="flex-1 bg-neutral-50 dark:bg-neutral-900/50 p-6 rounded-lg border border-neutral-200 dark:border-neutral-700 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-neutral-600 dark:text-neutral-400 font-medium">Sewa Pokok Kamar Bulanan</span>
                        <span class="text-neutral-900 dark:text-white font-medium">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    @if($pembayaran->denda > 0)
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-red-600 dark:text-red-400 font-medium">Denda / Keterlambatan</span>
                        <span class="text-red-600 dark:text-red-400 font-medium">Rp {{ number_format($pembayaran->denda, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="border-t border-neutral-300 dark:border-neutral-600 pt-4 mt-2 flex justify-between items-center">
                        <span class="text-neutral-900 dark:text-white font-bold text-lg">TOTAL KESELURUHAN</span>
                        <span class="text-blue-600 dark:text-blue-400 font-bold text-2xl">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>

                <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4 dark:text-white">Data Realisasi & Catatan Khusus</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm mt-2 flex-1">
                    <div>
                        <dt class="font-medium text-neutral-500 dark:text-neutral-400">Tanggal Pelunasan Diambil</dt>
                        <dd class="mt-1 text-neutral-900 dark:text-white">{{ $pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d/m/Y') : 'BELUM DIBAYAR / KOSONG' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-neutral-500 dark:text-neutral-400">Metode Pembayaran</dt>
                        <dd class="mt-1 text-neutral-900 dark:text-white">{{ $pembayaran->metode_pembayaran ?: '-' }}</dd>
                    </div>
                    @if($pembayaran->bukti_bayar)
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-neutral-500 dark:text-neutral-400">Foto Struk / Bukti Rekening Transfer</dt>
                        <dd class="mt-2">
                            <a href="{{ Storage::url($pembayaran->bukti_bayar) }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-3 py-1.5 text-xs font-semibold text-blue-800 bg-blue-100 rounded-lg shrink-0 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50 transition">Lihat Lampiran Scan</a>
                        </dd>
                    </div>
                    @endif
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-neutral-500 dark:text-neutral-400">Keterangan / Notes</dt>
                        <dd class="mt-1 bg-neutral-100 dark:bg-neutral-800/80 border border-neutral-200 dark:border-neutral-700 p-3 rounded-lg text-neutral-900 dark:text-white">{{ $pembayaran->keterangan ?: 'Tidak ada catatan.' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-layouts::app>
