<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
                <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-100">Data Kamar</h3>
                <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ $totalKamar }} <span class="text-sm font-normal text-neutral-500">Total</span></p>
                <p class="text-sm text-green-600 dark:text-green-400 mt-1">{{ $kamarTersedia }} Tersedia</p>
            </div>
            <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
                <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-100">Penghuni Aktif</h3>
                <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ $penghuniAktif }}</p>
            </div>
            <div class="p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800">
                <h3 class="text-lg font-medium text-neutral-900 dark:text-neutral-100">Pemasukan Bulan Ini</h3>
                <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="relative h-full flex-1 p-6 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100">
            <h3 class="text-xl font-bold mb-4">Halo, {{ auth()->user()->name }}</h3>
            <p>Selamat datang di Sistem Informasi Manajemen Kos. Gunakan menu navigasi untuk mengelola data operasional kos.</p>
        </div>
    </div>
</x-layouts::app>
