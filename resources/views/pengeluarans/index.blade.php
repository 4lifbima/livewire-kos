<x-layouts::app :title="__('Daftar Pengeluaran')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Manajemen Pengeluaran Operasional</h2>
            <a href="{{ route('pengeluarans.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition w-full sm:w-auto text-center">Catat Pengeluaran Baru</a>
        </div>

        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Statistik Ringkasan -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-2">
            @php 
                $kategoriColors = [
                    'listrik' => 'text-yellow-600 bg-yellow-50 dark:bg-yellow-900/20 dark:text-yellow-400',
                    'air' => 'text-blue-600 bg-blue-50 dark:bg-blue-900/20 dark:text-blue-400',
                    'internet' => 'text-indigo-600 bg-indigo-50 dark:bg-indigo-900/20 dark:text-indigo-400',
                    'kebersihan' => 'text-green-600 bg-green-50 dark:bg-green-900/20 dark:text-green-400',
                    'perbaikan' => 'text-red-600 bg-red-50 dark:bg-red-900/20 dark:text-red-400',
                    'lainnya' => 'text-gray-600 bg-gray-50 dark:bg-gray-900/20 dark:text-gray-400',
                ];
                $totalSistem = 0;
            @endphp
            @foreach($kategoriStats as $stat)
                @php $totalSistem += $stat->total; @endphp
                <div class="p-3 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 flex flex-col items-center justify-center text-center shadow-sm">
                    <span class="text-xs font-semibold uppercase mb-1 {{ $kategoriColors[$stat->kategori] ?? 'text-neutral-500' }} px-2 py-0.5 rounded-full">{{ $stat->kategori }}</span>
                    <span class="font-bold text-neutral-900 dark:text-white mt-1 text-sm tracking-tight overflow-hidden text-ellipsis w-full" title="Rp {{ number_format($stat->total, 0, ',', '.') }}">
                        {{ $stat->total >= 1000000 ? number_format($stat->total / 1000000, 1, ',', '.') . ' Jt' : number_format($stat->total / 1000, 0, ',', '.') . ' Rb' }}
                    </span>
                </div>
            @endforeach
            <div class="p-3 rounded-lg border border-blue-300 dark:border-blue-700 bg-blue-50 dark:bg-blue-900/20 flex flex-col items-center justify-center text-center shadow-sm lg:col-span-full xl:col-span-1 xl:col-start-6">
                <span class="text-xs font-semibold uppercase mb-1 text-blue-800 dark:text-blue-300">TOTAL KESELURUHAN</span>
                <span class="font-bold text-blue-600 dark:text-blue-400 mt-1 text-base tracking-tight overflow-hidden text-ellipsis w-full" title="Rp {{ number_format($totalSistem, 0, ',', '.') }}">
                    Rp {{ $totalSistem >= 1000000 ? number_format($totalSistem / 1000000, 1, ',', '.') . ' Jt' : number_format($totalSistem, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 mt-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-neutral-500 dark:text-neutral-400">
                    <thead class="text-xs text-neutral-700 uppercase bg-neutral-50 dark:bg-neutral-900 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-700">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Tanggal</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Kategori</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Deskripsi</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100 text-right">Jumlah</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengeluarans as $p)
                        <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700">
                            <td class="px-6 py-4 font-medium text-neutral-900 dark:text-white whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="uppercase text-xs font-bold px-2 py-1 rounded {{ $kategoriColors[$p->kategori] ?? 'bg-neutral-100 text-neutral-800' }}">
                                    {{ $p->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4 w-1/3">
                                <div class="font-medium text-neutral-900 dark:text-white truncate max-w-xs" title="{{ $p->deskripsi }}">{{ $p->deskripsi }}</div>
                                @if($p->bukti_struk)
                                    <span class="inline-flex items-center gap-1 text-[10px] text-blue-600 mt-1"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg> Ada Struk</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right font-semibold whitespace-nowrap">
                                Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 flex gap-2 justify-center">
                                <a href="{{ route('pengeluarans.show', $p) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Detail</a>
                                <a href="{{ route('pengeluarans.edit', $p) }}" class="font-medium text-yellow-600 dark:text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('pengeluarans.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini permanen?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">Tidak ada pencatatan operasional pengeluaran saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($pengeluarans->hasPages())
            <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900">
                {{ $pengeluarans->links() }}
            </div>
            @endif
        </div>
    </div>
</x-layouts::app>
