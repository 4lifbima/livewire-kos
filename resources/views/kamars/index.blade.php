<x-layouts::app :title="__('Daftar Kamar')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Manajemen Kamar</h2>
            <a href="{{ route('kamars.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Tambah Kamar</a>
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
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">No. Kamar</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Tipe</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Harga/Bulan</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Status</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-neutral-900 dark:text-neutral-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kamars as $kamar)
                        <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700">
                            <td class="px-6 py-4 font-medium text-neutral-900 whitespace-nowrap dark:text-white">
                                <a href="{{ route('kamars.show', $kamar) }}" class="hover:underline">{{ $kamar->nomor_kamar }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $kamar->tipe }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($kamar->status == 'tersedia')
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Tersedia</span>
                                @elseif($kamar->status == 'terisi')
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 dark:text-blue-400">Terisi</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900/30 border border-red-200 dark:border-red-800 dark:text-red-400">Perbaikan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-3">
                                <a href="{{ route('kamars.edit', $kamar) }}" class="font-medium text-yellow-600 dark:text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('kamars.destroy', $kamar) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">Tidak ada data kamar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($kamars->hasPages())
            <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900">
                {{ $kamars->links() }}
            </div>
            @endif
        </div>
    </div>
</x-layouts::app>
