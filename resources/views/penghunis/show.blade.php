<x-layouts::app :title="__('Detail Penghuni')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('penghunis.index') }}" class="text-neutral-500 hover:text-neutral-900 dark:hover:text-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-neutral-900 dark:text-neutral-100">Detail Penghuni: {{ $penghuni->nama_lengkap }}</h2>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('penghunis.aktivasi', $penghuni) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="{{ $penghuni->status == 'aktif' ? 'tidak_aktif' : 'aktif' }}">
                    <button type="submit" class="px-4 py-2 border border-neutral-300 dark:border-neutral-600 shadow-sm text-neutral-700 dark:text-neutral-300 bg-white dark:bg-neutral-800 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-700 transition">
                        {{ $penghuni->status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
                <a href="{{ route('penghunis.edit', $penghuni) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">Edit Penghuni</a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <!-- Informasi Pribadi -->
            <div class="lg:col-span-1 border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white dark:bg-neutral-800">
                <div class="p-6">
                    <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4 dark:text-white">Profil Penghuni</h3>
                    <div class="flex flex-col items-center mb-6">
                        <div class="w-24 h-24 bg-neutral-200 dark:bg-neutral-700 rounded-full flex items-center justify-center text-3xl text-neutral-500 dark:text-neutral-400 font-bold mb-4">
                            {{ collect(explode(' ', $penghuni->nama_lengkap))->map(fn($w) => substr($w, 0, 1))->take(2)->join('') }}
                        </div>
                        <h4 class="text-lg font-bold text-neutral-900 dark:text-white">{{ $penghuni->nama_lengkap }}</h4>
                        <p class="text-neutral-500 dark:text-neutral-400">{{ $penghuni->pekerjaan }}</p>
                        <div class="mt-2">
                            @if($penghuni->status == 'aktif')
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900/30 border border-green-200 dark:border-green-800 dark:text-green-400">Aktif</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-800 border border-gray-200 dark:border-gray-700 dark:text-gray-300">Tidak Aktif</span>
                            @endif
                        </div>
                    </div>

                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">NIK</dt>
                            <dd class="text-neutral-900 dark:text-white">{{ $penghuni->nik }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Tempat, Tanggal Lahir</dt>
                            <dd class="text-neutral-900 dark:text-white">{{ $penghuni->tempat_lahir }}, {{ $penghuni->tanggal_lahir?->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Jenis Kelamin</dt>
                            <dd class="text-neutral-900 dark:text-white">{{ $penghuni->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Nomor HP</dt>
                            <dd class="text-neutral-900 dark:text-white">{{ $penghuni->no_hp }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Alamat Asal</dt>
                            <dd class="text-neutral-900 dark:text-white">{{ $penghuni->alamat_asal }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-neutral-500 dark:text-neutral-400">Akun User</dt>
                            <dd class="text-neutral-900 dark:text-white">
                                @if($penghuni->user_id)
                                    <span class="text-green-600 dark:text-green-400">{{ $penghuni->user->email }}</span>
                                @else
                                    <span class="text-neutral-400 italic">Belum dibuat</span>
                                @endif
                            </dd>
                        </div>
                        @if($penghuni->foto_ktp)
                        <div class="pt-2">
                            <a href="{{ Storage::url($penghuni->foto_ktp) }}" target="_blank" class="text-blue-600 hover:underline dark:text-blue-400 font-medium">Lihat Foto KTP</a>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Kontrak & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Kontrak Aktif -->
                <div class="p-6 border border-neutral-200 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800">
                    <h3 class="font-semibold text-lg border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4 dark:text-white">Kontrak Aktif</h3>
                    @if($penghuni->kontrakAktif)
                        <div class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-100 dark:border-blue-800">
                            <div>
                                <p class="text-sm text-blue-600 dark:text-blue-400 font-medium">Kamar</p>
                                <a href="{{ route('kamars.show', $penghuni->kontrakAktif->kamar) }}" class="text-xl font-bold text-neutral-900 dark:text-white hover:underline">{{ $penghuni->kontrakAktif->kamar->nomor_kamar }}</a>
                                <p class="text-sm text-neutral-500 mt-1 dark:text-neutral-400">
                                    {{ \Carbon\Carbon::parse($penghuni->kontrakAktif->tanggal_mulai)->format('d M Y') }} 
                                    - 
                                    {{ \Carbon\Carbon::parse($penghuni->kontrakAktif->tanggal_selesai)->format('d M Y') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-neutral-500 dark:text-neutral-400">Harga Sewa</p>
                                <p class="font-bold text-neutral-900 dark:text-white">Rp {{ number_format($penghuni->kontrakAktif->harga_sepakatan, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-6 text-neutral-500 dark:text-neutral-400">
                            <p>Penghuni ini tidak memiliki kontrak aktif.</p>
                            <a href="{{ route('kontraks.create') }}?penghuni_id={{ $penghuni->id }}" class="mt-2 text-blue-600 dark:text-blue-400 hover:underline inline-block font-medium">Buat Kontrak Baru</a>
                        </div>
                    @endif
                </div>

                <!-- Histori Pembayaran Terakhir -->
                <div class="p-6 border border-neutral-200 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800">
                    <div class="flex justify-between items-center border-b border-neutral-200 dark:border-neutral-700 pb-2 mb-4">
                        <h3 class="font-semibold text-lg dark:text-white">Pembayaran Terakhir</h3>
                        <a href="{{ route('pembayarans.index') }}?penghuni_id={{ $penghuni->id }}" class="text-sm text-blue-600 hover:underline dark:text-blue-400 font-medium">Lihat Semua</a>
                    </div>
                    
                    @if($penghuni->pembayarans->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-neutral-500 dark:text-neutral-400">
                                <thead class="text-xs text-neutral-500 uppercase bg-neutral-50 dark:bg-neutral-900 dark:text-neutral-400 border-b border-neutral-200 dark:border-neutral-700">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">Bulan/Tahun</th>
                                        <th scope="col" class="px-4 py-3">Jatuh Tempo</th>
                                        <th scope="col" class="px-4 py-3">Total Bayar</th>
                                        <th scope="col" class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penghuni->pembayarans as $pembayaran)
                                    <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700">
                                        <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">{{ date('F', mktime(0, 0, 0, $pembayaran->bulan, 1)) }} {{ $pembayaran->tahun }}</td>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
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
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 my-4">Belum ada history pembayaran.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
