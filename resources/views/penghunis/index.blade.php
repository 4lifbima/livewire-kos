<x-layouts::app :title="__('Daftar Penghuni')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Manajemen Penghuni</h2>
            <a href="{{ route('penghunis.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Tambah Penghuni</a>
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
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Nama Lengkap</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">No. Kontak</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Kamar Aktif</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Status</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penghunis as $penghuni)
                        <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700">
                            <td class="px-6 py-4 font-medium text-neutral-900 whitespace-nowrap dark:text-white">
                                <a href="{{ route('penghunis.show', $penghuni) }}" class="hover:underline">{{ $penghuni->nama_lengkap }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $penghuni->no_hp }}</td>
                            <td class="px-6 py-4">
                                @if($penghuni->kontrakAktif)
                                    <a href="{{ route('kamars.show', $penghuni->kontrakAktif->kamar) }}" class="text-blue-600 hover:underline dark:text-blue-400">
                                        {{ $penghuni->kontrakAktif->kamar->nomor_kamar }}
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($penghuni->status == 'aktif')
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Aktif</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-800 border border-gray-200 dark:border-gray-700 dark:text-gray-300">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-3">
                                <a href="{{ route('penghunis.edit', $penghuni) }}" class="font-medium text-yellow-600 dark:text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('penghunis.destroy', $penghuni) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penghuni ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">Tidak ada data penghuni.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($penghunis->hasPages())
            <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900">
                {{ $penghunis->links() }}
            </div>
            @endif
        </div>
    </div>
</x-layouts::app>
