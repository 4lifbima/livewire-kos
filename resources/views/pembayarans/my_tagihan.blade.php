<x-layouts::app :title="__('Tagihan Aktif')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Tagihan Belum Dibayar / Terlambat</h2>
        </div>

        @if($tagihans->isEmpty())
            <div class="flex flex-col items-center justify-center p-12 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800 text-center">
                <div class="w-20 h-20 mb-4 rounded-full bg-green-100 dark:bg-green-800/50 flex items-center justify-center text-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h3 class="font-bold text-green-800 dark:text-green-400 text-lg">Semua Tagihan Lunas</h3>
                <p class="text-sm text-green-600 mt-2 dark:text-green-500 max-w-md">Terima kasih, Anda tidak memiliki tagihan aktif atau tunggakan saat ini. Riwayat pembayaran lengkap bisa dilihat <a href="{{ route('my-pembayaran') }}" class="underline font-bold">di sini</a>.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($tagihans as $tagihan)
                    <div class="border border-red-200 dark:border-red-900/50 bg-white dark:bg-neutral-800 rounded-xl overflow-hidden shadow-sm flex flex-col items-center">
                        <div class="w-full bg-red-600 dark:bg-red-700 h-2"></div>
                        <div class="p-6 w-full flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-xs uppercase tracking-wider text-neutral-400 mb-1">Status</h3>
                                    @if($tagihan->status == 'terlambat')
                                        <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded border border-red-200 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400">TELAH TERLAMBAT !</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-0.5 rounded border border-yellow-200 dark:bg-yellow-900/30 dark:border-yellow-800 dark:text-yellow-400">HARUS DIBAYAR</span>
                                    @endif
                                </div>
                                <span class="bg-neutral-100 text-neutral-600 dark:bg-neutral-700 border border-neutral-200 dark:border-neutral-600 dark:text-neutral-300 text-xs font-medium px-2 py-0.5 rounded">Kamar {{ $tagihan->kamar->nomor_kamar }}</span>
                            </div>

                            <div class="mb-4 text-center py-4 bg-neutral-50 dark:bg-neutral-900/50 rounded-lg border border-neutral-100 dark:border-neutral-700/50">
                                <p class="text-neutral-500 dark:text-neutral-400 text-sm mb-1">Periode {{ date('F', mktime(0, 0, 0, $tagihan->bulan, 1)) }} {{ $tagihan->tahun }}</p>
                                <p class="text-3xl font-extrabold text-red-600 dark:text-red-400">Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</p>
                            </div>

                            <div class="space-y-2 mb-6 flex-1 text-sm text-neutral-600 dark:text-neutral-400">
                                <div class="flex justify-between border-b border-neutral-100 dark:border-neutral-700 pb-2">
                                    <span>No. Invoice:</span>
                                    <span class="font-medium text-neutral-900 dark:text-white">{{ $tagihan->no_invoice }}</span>
                                </div>
                                <div class="flex justify-between border-b border-neutral-100 dark:border-neutral-700 pb-2">
                                    <span>Jatuh Tempo Pada:</span>
                                    <span class="font-medium text-red-600 dark:text-red-400">{{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d F Y') }}</span>
                                </div>
                                @if($tagihan->denda > 0)
                                <div class="flex justify-between pb-2 text-xs text-red-500">
                                    <span class="italic">*(Termasuk denda keterlambatan)</span>
                                </div>
                                @endif
                            </div>

                            <a href="{{ route('pembayarans.invoice', $tagihan) }}" target="_blank" class="w-full justify-center flex items-center gap-2 py-2.5 px-4 rounded-lg bg-neutral-900 text-white dark:bg-neutral-100 dark:text-neutral-900 hover:bg-neutral-800 transition font-medium text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                  <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                  <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                                </svg>
                                Cetak Invoice Transfer
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
