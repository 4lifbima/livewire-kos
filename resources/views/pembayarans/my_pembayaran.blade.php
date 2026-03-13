<x-layouts::app :title="__('Daftar Pembayaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Riwayat Pembayaran Saya</h2>
        </div>

        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            @if($pembayarans->isEmpty())
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <div class="w-20 h-20 mb-4 rounded-full bg-neutral-100 dark:bg-neutral-700/50 flex items-center justify-center text-neutral-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-neutral-900 dark:text-white">Tidak Ada Riwayat</h3>
                    <p class="text-sm text-neutral-500 mt-1 max-w-sm">Anda belum memiliki riwayat/catatan pembayaran berstatus lunas maupun belum.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-neutral-500 dark:text-neutral-400">
                        <thead class="text-xs text-neutral-700 uppercase bg-neutral-50 dark:bg-neutral-900 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Bulan & Tahun</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">No. Invoice</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Jatuh Tempo</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Total Tagihan</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Status</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Unduh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayarans as $p)
                            <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700">
                                <td class="px-6 py-4 font-bold text-neutral-900 dark:text-white whitespace-nowrap">
                                    {{ date('F', mktime(0, 0, 0, $p->bulan, 1)) }} {{ $p->tahun }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('pembayarans.show', $p) }}" class="text-blue-600 hover:underline dark:text-blue-400">{{ $p->no_invoice }}</a>
                                    <div class="text-xs text-neutral-500">Kamar {{ $p->kamar->nomor_kamar }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @if($p->status == 'lunas')
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Lunas</span>
                                    @elseif($p->status == 'belum_lunas')
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 dark:text-yellow-400">Belum Lunas</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900/30 border border-red-200 dark:border-red-800 dark:text-red-400">Terlambat</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('pembayarans.invoice', $p) }}" target="_blank" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Invoice</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($pembayarans->hasPages())
                <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900">
                    {{ $pembayarans->links() }}
                </div>
                @endif
            @endif
        </div>
    </div>
</x-layouts::app>
