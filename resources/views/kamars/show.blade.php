<x-layouts::app :title="__('Detail Kamar')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('kamars.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Detail Kamar: {{ $kamar->nomor_kamar }}</h2>
            </div>
            <a href="{{ route('kamars.edit', $kamar) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">Edit Kamar</a>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <!-- Informasi Kamar -->
            <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100">
                <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4">Informasi Kamar</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Status</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">
                            @if($kamar->status == 'tersedia')
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Tersedia</span>
                            @elseif($kamar->status == 'terisi')
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 dark:text-blue-400">Terisi</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900/30 border border-red-200 dark:border-red-800 dark:text-red-400">Perbaikan</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Tipe</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">{{ $kamar->tipe }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Harga/Bulan</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">Rp {{ number_format($kamar->harga_per_bulan, 0, ',', '.') }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Kapasitas</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">{{ $kamar->kapasitas }} Orang</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Fasilitas</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">{{ $kamar->fasilitas ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Deskripsi</dt>
                        <dd class="mt-1 text-sm text-neutral-900 dark:text-white">{{ $kamar->deskripsi ?: '-' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Penghuni Saat Ini / History -->
            <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100">
                <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4">Penghuni Terakhir</h3>
                
                @if($kamar->kontraks->isNotEmpty())
                    <ul class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @foreach($kamar->kontraks->sortByDesc('tanggal_mulai')->take(3) as $kontrak)
                        <li class="py-3">
                            <p class="text-sm font-medium text-neutral-900 dark:text-white">{{ $kontrak->penghuni->nama_lengkap }}</p>
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                {{ \Carbon\Carbon::parse($kontrak->tanggal_mulai)->format('d M Y') }} 
                                - 
                                {{ \Carbon\Carbon::parse($kontrak->tanggal_selesai)->format('d M Y') }}
                                <span class="ml-2 px-2 py-0.5 rounded text-xs {{ $kontrak->status == 'aktif' ? 'bg-green-100 text-green-800 border border-green-200 dark:border-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-800 border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ ucfirst($kontrak->status) }}
                                </span>
                            </p>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-2">Belum ada history penghuni untuk kamar ini.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>
