<x-layouts::app :title="__('Laporan Keuangan')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Laporan Keuangan Bulanan</h2>
            
            <form action="{{ route('laporans.index') }}" method="GET" class="flex items-center gap-2 bg-white dark:bg-neutral-800 p-2 rounded-lg border border-neutral-200 dark:border-neutral-700 shadow-sm">
                <select name="bulan" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white">
                    @for($i=1; $i<=12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                    @endfor
                </select>
                <input type="number" name="tahun" value="{{ $tahun }}" class="w-24 bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white" min="2000" max="2099">
                <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition">Tampilkan</button>
            </form>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="grid gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-green-200 dark:border-green-800 bg-green-50/50 dark:bg-green-900/10 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-2 text-green-600 dark:text-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h3 class="font-bold text-sm tracking-wide uppercase">Total Pemasukan</h3>
                </div>
                <p class="text-3xl font-black text-green-700 dark:text-green-400">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                <p class="text-xs text-green-600/70 mt-1">Dari {{ $pemasukans->count() }} transaksi lunas</p>
            </div>
            
            <div class="relative overflow-hidden rounded-xl border border-red-200 dark:border-red-800 bg-red-50/50 dark:bg-red-900/10 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-2 text-red-600 dark:text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                    <h3 class="font-bold text-sm tracking-wide uppercase">Total Pengeluaran</h3>
                </div>
                <p class="text-3xl font-black text-red-700 dark:text-red-400">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                <p class="text-xs text-red-600/70 mt-1">Dari {{ $pengeluarans->count() }} item operasional</p>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50/50 dark:bg-blue-900/10 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-2 text-blue-600 dark:text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                    </svg>
                    <h3 class="font-bold text-sm tracking-wide uppercase">Laba Bersih</h3>
                </div>
                <p class="text-3xl font-black {{ $labaBersih >= 0 ? 'text-blue-700 dark:text-blue-400' : 'text-orange-600 dark:text-orange-500' }}">Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
                <p class="text-xs {{ $labaBersih >= 0 ? 'text-blue-600/70' : 'text-orange-600/70' }} mt-1">Pendapatan dikurangi Biaya Operasional</p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 mt-4">
            <!-- Pemasukan -->
            <div class="border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="px-6 py-4 border-b border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900/50">
                    <h3 class="font-bold text-neutral-900 dark:text-white">Rincian Pemasukan Sewa</h3>
                </div>
                <div class="flex-1 overflow-auto max-h-[500px]">
                    @if($pemasukans->isEmpty())
                        <div class="p-6 text-center text-neutral-500">Belum ada pemasukan lunas pada bulan ini.</div>
                    @else
                        <ul class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach($pemasukans as $p)
                                <li class="px-6 py-4 flex justify-between items-center hover:bg-neutral-50 dark:hover:bg-neutral-700/50">
                                    <div>
                                        <div class="font-medium text-neutral-900 dark:text-white">{{ $p->no_invoice }} - Kamar {{ $p->kamar->nomor_kamar }}</div>
                                        <div class="text-xs text-neutral-500">{{ $p->penghuni->nama_lengkap }} ({{ \Carbon\Carbon::parse($p->tanggal_bayar ?? $p->updated_at)->format('d M Y') }})</div>
                                    </div>
                                    <div class="font-bold text-green-600 dark:text-green-400">
                                        +Rp {{ number_format($p->total_bayar, 0, ',', '.') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="px-6 py-3 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900/50 flex justify-between">
                    <span class="font-bold text-neutral-700 dark:text-neutral-300">Total</span>
                    <span class="font-bold text-green-700 dark:text-green-400">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Pengeluaran -->
            <div class="border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="px-6 py-4 border-b border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900/50 border-t-4 border-t-red-500">
                    <h3 class="font-bold text-neutral-900 dark:text-white">Rata-rata Pengeluaran Berdasarkan Kategori</h3>
                </div>
                <div class="p-6">
                    @if($pengeluaranKategori->isEmpty())
                        <div class="text-center text-neutral-500 py-10">Tidak ada pengeluaran dicatat bulan ini.</div>
                    @else
                        <div class="space-y-4">
                            @php 
                                $kategoriColors = [
                                    'listrik' => 'bg-yellow-500',
                                    'air' => 'bg-blue-500',
                                    'internet' => 'bg-indigo-500',
                                    'kebersihan' => 'bg-green-500',
                                    'perbaikan' => 'bg-red-500',
                                    'lainnya' => 'bg-gray-500',
                                ];
                            @endphp
                            
                            @foreach($pengeluaranKategori as $kat)
                                @php $pct = $totalPengeluaran > 0 ? ($kat->total / $totalPengeluaran) * 100 : 0; @endphp
                                <div>
                                    <div class="flex justify-between mb-1 text-sm font-medium">
                                        <span class="uppercase text-neutral-700 dark:text-neutral-300">{{ $kat->kategori }}</span>
                                        <span class="text-neutral-900 dark:text-white">Rp {{ number_format($kat->total, 0, ',', '.') }} ({{ round($pct) }}%)</span>
                                    </div>
                                    <div class="w-full bg-neutral-200 rounded-full h-2.5 dark:bg-neutral-700 overflow-hidden">
                                        <div class="{{ $kategoriColors[$kat->kategori] ?? 'bg-neutral-500' }} h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <h3 class="px-6 py-3 border-t border-b border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900/50 font-bold text-neutral-900 dark:text-white mt-auto">Riwayat Rinci Transaksi Out</h3>
                <div class="flex-1 overflow-auto max-h-[300px]">
                    @if($pengeluarans->isEmpty())
                        <div class="p-6 text-center text-neutral-500">Kosong</div>
                    @else
                        <ul class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach($pengeluarans->sortByDesc('tanggal') as $pengeluaran)
                                <li class="px-6 py-3 flex justify-between items-center hover:bg-neutral-50 dark:hover:bg-neutral-700/50">
                                    <div class="max-w-[70%]">
                                        <div class="font-medium text-sm text-neutral-900 dark:text-white truncate">{{ $pengeluaran->deskripsi }}</div>
                                        <div class="text-[11px] text-neutral-500">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d M Y') }} - <span class="uppercase font-semibold text-red-400">{{ $pengeluaran->kategori }}</span></div>
                                    </div>
                                    <div class="font-bold text-red-600 dark:text-red-400 text-sm">
                                        -Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
