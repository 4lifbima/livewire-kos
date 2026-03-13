<x-layouts::app :title="__('Daftar Pembayaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Manajemen Pembayaran / Tagihan</h2>
            <a href="{{ route('pembayarans.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Buat Tagihan Baru</a>
        </div>

        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-neutral-500 dark:text-neutral-400">
                    <thead class="text-xs text-neutral-700 uppercase bg-neutral-50 dark:bg-neutral-900 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-700">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">No. Invoice</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Penghuni</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Periode Tayang</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Total Bayar</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Status</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Tgl Jatuh Tempo</th>
                            <th scope="col" class="px-6 py-4 font-semibold mr-1 text-center text-neutral-900 dark:text-neutral-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembayarans as $p)
                        <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700">
                            <td class="px-6 py-4 font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                <a href="{{ route('pembayarans.show', $p) }}" class="hover:underline">{{ $p->no_invoice }}</a>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-neutral-900 dark:text-white">{{ $p->penghuni->nama_lengkap }}</div>
                                <div class="text-xs text-neutral-500">Kamar: {{ $p->kamar->nomor_kamar }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs whitespace-nowrap">
                                {{ date('F', mktime(0, 0, 0, $p->bulan, 1)) }} {{ $p->tahun }}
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
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 flex flex-wrap gap-2 justify-center">
                                <a href="{{ route('pembayarans.show', $p) }}" class="font-medium px-2 py-1 bg-neutral-100 dark:bg-neutral-700 rounded text-neutral-700 dark:text-neutral-200 hover:bg-neutral-200 dark:hover:bg-neutral-600">Detail</a>
                                <a href="{{ route('pembayarans.edit', $p) }}" class="font-medium px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 rounded text-yellow-700 dark:text-yellow-400 hover:bg-yellow-200 dark:hover:bg-yellow-900/50">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">Tidak ada data pembayaran/tagihan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($pembayarans->hasPages())
            <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900">
                {{ $pembayarans->links() }}
            </div>
            @endif
        </div>
    </div>
</x-layouts::app>
