<x-layouts::app :title="__('Detail Kontrak')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('kontraks.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Detail Kontrak Sewa</h2>
            </div>
            
            @if($kontrak->status == 'aktif')
            <div class="flex gap-2">
                <a href="{{ route('kontraks.edit', $kontrak) }}" class="px-4 py-2 border border-neutral-300 dark:border-neutral-600 shadow-sm text-neutral-700 dark:text-neutral-300 bg-white dark:bg-neutral-800 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-700 transition">Edit Data</a>
                <form action="{{ route('kontraks.terminate', $kontrak) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="alasan" value="selesai">
                    <input type="hidden" name="catatan" value="Dihentikan manual dari detail kontrak.">
                    <button type="submit" onclick="return confirm('Akhiri kontrak ini dan kosongkan kamar?')" class="px-4 py-2 bg-red-600 text-white shadow-sm rounded-lg hover:bg-red-700 transition">Akhiri Kontrak</button>
                </form>
            </div>
            @endif
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <!-- Informasi Utama -->
            <div class="lg:col-span-1 border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800 pb-0">
                <div class="bg-blue-600 p-6 text-white text-center">
                    <h3 class="text-2xl font-bold mb-1">Kamar {{ $kontrak->kamar->nomor_kamar }}</h3>
                    <p class="text-blue-100 opacity-90">{{ $kontrak->kamar->tipe }}</p>
                    <div class="mt-4">
                        @if($kontrak->status == 'aktif')
                            <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-semibold border border-white/30 backdrop-blur-sm shadow-sm">AKTIF BERJALAN</span>
                        @elseif($kontrak->status == 'selesai')
                            <span class="bg-black/30 text-white px-3 py-1 rounded-full text-sm font-semibold">TELAH SELESAI</span>
                        @else
                            <span class="bg-red-500/80 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-sm">BERMASALAH</span>
                        @endif
                    </div>
                </div>
                
                <div class="p-6">
                    <dl class="space-y-4 text-sm mt-2">
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Penghuni Terdaftar</dt>
                            <dd class="text-neutral-900 dark:text-white font-semibold text-base">
                                <a href="{{ route('penghunis.show', $kontrak->penghuni) }}" class="text-blue-600 hover:underline dark:text-blue-400">{{ $kontrak->penghuni->nama_lengkap }}</a>
                            </dd>
                            <dd class="text-neutral-500 dark:text-neutral-400 text-xs">{{ $kontrak->penghuni->nik }}</dd>
                        </div>
                        <hr class="border-neutral-200 dark:border-neutral-700">
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Masa Sewa Kontrak</dt>
                            <dd class="text-neutral-900 dark:text-white">
                                {{ \Carbon\Carbon::parse($kontrak->tanggal_mulai)->format('d F Y') }} <br> 
                                <span class="text-neutral-400">sampai dengan</span> <br>
                                {{ \Carbon\Carbon::parse($kontrak->tanggal_selesai)->format('d F Y') }}
                            </dd>
                        </div>
                        <hr class="border-neutral-200 dark:border-neutral-700">
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Harga Disepakati</dt>
                            <dd class="text-neutral-900 dark:text-white font-bold text-lg">Rp {{ number_format($kontrak->harga_sepakatan, 0, ',', '.') }}<span class="text-xs font-normal text-neutral-500">/bulan</span></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Uang Deposit Jaminan</dt>
                            <dd class="text-neutral-900 dark:text-white">Rp {{ number_format($kontrak->deposit, 0, ',', '.') }}</dd>
                        </div>
                        <hr class="border-neutral-200 dark:border-neutral-700">
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Catatan Kontrak</dt>
                            <dd class="text-neutral-900 dark:text-white whitespace-pre-wrap mt-1 p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-lg text-xs">{{ $kontrak->catatan ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- List Pembayaran atas Kontrak ini -->
            <div class="lg:col-span-2 space-y-6 flex flex-col">
                <div class="p-6 border border-neutral-200 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 flex-1 flex flex-col">
                    <div class="flex justify-between items-center border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4">
                        <h3 class="font-semibold text-lg dark:text-white">Tagihan & Pembayaran (Kontrak Ini)</h3>
                        <a href="{{ route('pembayarans.create') }}?kontrak_id={{ $kontrak->id }}" class="text-sm px-3 py-1 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition">Buat Invoice</a>
                    </div>
                    
                    @if($kontrak->pembayarans->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-neutral-500 dark:text-neutral-400">
                                <thead class="text-xs text-neutral-500 uppercase bg-neutral-50 dark:bg-neutral-900 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-700">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">No. Invoice</th>
                                        <th scope="col" class="px-4 py-3">Periode</th>
                                        <th scope="col" class="px-4 py-3">Jatuh Tempo</th>
                                        <th scope="col" class="px-4 py-3">Total Tagihan</th>
                                        <th scope="col" class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kontrak->pembayarans->sortByDesc('tahun')->sortByDesc('bulan') as $pembayaran)
                                    <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700">
                                        <td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">
                                            <a href="{{ route('pembayarans.show', $pembayaran) }}" class="hover:underline">{{ $pembayaran->no_invoice }}</a>
                                        </td>
                                        <td class="px-4 py-3">{{ date('M', mktime(0, 0, 0, $pembayaran->bulan, 1)) }} {{ $pembayaran->tahun }}</td>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 font-semibold">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3">
                                            @if($pembayaran->status == 'lunas')
                                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Lunas</span>
                                            @elseif($pembayaran->status == 'belum_lunas')
                                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 dark:text-yellow-400">Belum Lunas</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900/30 border border-red-200 dark:border-red-800 dark:text-red-400">Terlambat</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="flex-1 flex items-center justify-center py-6 text-neutral-500 dark:text-neutral-400 bg-neutral-50 dark:bg-neutral-900/50 rounded-lg dashed border-2 border-neutral-200 dark:border-neutral-700">
                            <p class="text-sm">Belum ada invoice yang diterbitkan untuk kontrak ini.</p>
                        </div>
                    @endif
                </div>

                <!-- Fasilitas Tambahan (Optional) -->
                <div class="p-6 border border-neutral-200 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800">
                    <div class="flex justify-between items-center border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4">
                        <h3 class="font-semibold text-lg dark:text-white">Fasilitas Tambahan Berbayar</h3>
                    </div>
                    
                    @if($kontrak->fasilitasTambahan && $kontrak->fasilitasTambahan->isNotEmpty())
                        <ul class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach($kontrak->fasilitasTambahan as $fasilitas)
                            <li class="py-2 flex justify-between">
                                <span class="text-neutral-900 dark:text-neutral-300">{{ $fasilitas->nama_fasilitas }}</span>
                                <span class="font-medium text-neutral-900 dark:text-white">Rp {{ number_format($fasilitas->biaya_per_bulan, 0, ',', '.') }}/bln</span>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">Tidak ada fasilitas berbayar tambahan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
