<x-layouts::app :title="__('Dashboard Penghuni')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl max-w-7xl mx-auto">
        
        <!-- Welcome Section -->
        <div class="relative overflow-hidden rounded-2xl border border-blue-200 dark:border-blue-900 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-8 shadow-sm">
            <div class="relative z-10">
                <h2 class="text-2xl md:text-3xl font-black tracking-tight text-blue-900 dark:text-blue-100 mb-2">Halo, {{ auth()->user()->name }} 👋</h2>
                <p class="text-blue-700 dark:text-blue-300 md:text-lg max-w-2xl">Selamat datang di portal informasi penyewa kos. Anda dapat melihat ringkasan status sewa, tagihan terkini, dan riwayat pembayaran di sini.</p>
            </div>
            
            @if($kontrakAktif)
                <div class="mt-8 flex flex-wrap gap-4">
                    <div class="bg-white/60 dark:bg-neutral-900/50 backdrop-blur border border-blue-100 dark:border-blue-800/50 rounded-xl p-4 flex items-center gap-4 min-w-[200px]">
                        <div class="bg-blue-100 dark:bg-blue-900/50 p-3 rounded-lg text-blue-600 dark:text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-1.125 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                        </div>
                        <div>
                            <p class="text-xs text-blue-900/60 dark:text-blue-100/60 font-medium uppercase tracking-wider mb-1">Kamar Anda</p>
                            <p class="font-bold text-lg text-neutral-900 dark:text-white">Kamar {{ $kontrakAktif->kamar->nomor_kamar }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300 border border-orange-200 dark:border-orange-800/50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span class="text-sm font-medium">Anda belum memiliki kontrak sewa aktif saat ini.</span>
                </div>
            @endif
        </div>

        <!-- Quick Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Tagihan Aktif Card -->
            <a href="{{ route('my-tagihan') }}" class="group relative overflow-hidden rounded-xl border {{ $totalTagihan > 0 ? 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/10' : 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/10' }} p-6 transition hover:shadow-md">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 {{ $totalTagihan > 0 ? 'bg-red-100 text-red-600 dark:bg-red-900/50 dark:text-red-400' : 'bg-green-100 text-green-600 dark:bg-green-900/50 dark:text-green-400' }} rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                    <span class="text-xs font-semibold {{ $totalTagihan > 0 ? 'text-red-700 bg-red-100 dark:text-red-300 dark:bg-red-900/50' : 'text-green-700 bg-green-100 dark:text-green-300 dark:bg-green-900/50' }} px-2 py-1 rounded-full">
                        {{ $totalTagihan > 0 ? 'Perlu Dibayar' : 'Semua Lunas' }}
                    </span>
                </div>
                <h3 class="text-sm font-medium {{ $totalTagihan > 0 ? 'text-red-800 dark:text-red-200' : 'text-green-800 dark:text-green-200' }} mb-1">Total Tagihan Tertunda</h3>
                <p class="text-3xl font-black {{ $totalTagihan > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-1 text-sm font-medium {{ $totalTagihan > 0 ? 'text-red-700 dark:text-red-400 group-hover:text-red-800' : 'text-green-700 dark:text-green-400 group-hover:text-green-800' }}">
                    Lihat detail tagihan <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>

            <!-- Status Kontrak Card -->
            <a href="{{ route('my-kontrak') }}" class="group relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 p-6 transition hover:shadow-md">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    </div>
                    @if($kontrakAktif)
                        <span class="text-xs font-semibold text-indigo-700 bg-indigo-100 dark:text-indigo-300 dark:bg-indigo-900/50 px-2 py-1 rounded-full border border-indigo-200 dark:border-indigo-800">
                            {{ ucfirst($kontrakAktif->periode_sewa) }}
                        </span>
                    @endif
                </div>
                <h3 class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Masa Kontrak Berakhir</h3>
                <p class="text-2xl font-bold text-neutral-900 dark:text-white truncate">
                    {{ $kontrakAktif ? \Carbon\Carbon::parse($kontrakAktif->tanggal_selesai)->translatedFormat('d F Y') : '-' }}
                </p>
                <div class="mt-4 flex items-center gap-1 text-sm font-medium text-blue-600 dark:text-blue-400 group-hover:text-blue-700">
                    Buka informasi kontrak <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>

            <!-- Total Pembayaran Lunas -->
            <a href="{{ route('my-pembayaran') }}" class="group relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 p-6 transition hover:shadow-md">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-neutral-500 dark:text-neutral-400 mb-1">Riwayat Transaksi Sukses</h3>
                <p class="text-2xl font-bold text-neutral-900 dark:text-white truncate">
                    {{ $statusCounts['Lunas'] }} <span class="text-sm font-normal text-neutral-500">Invoice</span>
                </p>
                <div class="mt-4 flex items-center gap-1 text-sm font-medium text-blue-600 dark:text-blue-400 group-hover:text-blue-700">
                    Lihat histori pembayaran <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-2">
            
            <!-- Line Chart: Trend Pengeluaran Penyewa -->
            <div class="lg:col-span-2 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-bold text-lg text-neutral-900 dark:text-white">Tren Pembayaran Anda (6 Bulan)</h3>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">Total nominal yang Anda bayarkan per bulan</p>
                    </div>
                </div>
                
                <div class="relative flex-1 w-full min-h-[300px]">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Donut Chart: Komposisi Status Tagihan -->
            <div class="p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 shadow-sm flex flex-col">
                <div class="mb-6">
                    <h3 class="font-bold text-lg text-neutral-900 dark:text-white">Review Status Tagihan</h3>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Rasio keseluruhan dari riwayat awal</p>
                </div>
                
                <div class="relative flex-1 flex items-center justify-center w-full min-h-[250px]">
                    @if(array_sum($statusCounts) === 0)
                        <div class="text-center text-neutral-500">Belum ada data tagihan</div>
                    @else
                        <canvas id="statusChart"></canvas>
                    @endif
                </div>
                
                @if(array_sum($statusCounts) > 0)
                    <div class="mt-6 flex flex-col gap-3">
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> <span class="text-neutral-700 dark:text-neutral-300">Lunas</span></div>
                            <span class="font-bold text-neutral-900 dark:text-white">{{ $statusCounts['Lunas'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-orange-400"></span> <span class="text-neutral-700 dark:text-neutral-300">Belum Lunas</span></div>
                            <span class="font-bold text-neutral-900 dark:text-white">{{ $statusCounts['Belum Lunas'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> <span class="text-neutral-700 dark:text-neutral-300">Terlambat</span></div>
                            <span class="font-bold text-neutral-900 dark:text-white">{{ $statusCounts['Terlambat'] }}</span>
                        </div>
                    </div>
                @endif
            </div>
            
        </div>
    </div>

    <!-- Chart.js Injection -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:navigated', function() {
            // Chart.js global config for dark mode responsiveness
            const isDarkMode = document.documentElement.classList.contains('dark');
            const textColor = isDarkMode ? '#9ca3af' : '#4b5563';
            const gridColor = isDarkMode ? '#374151' : '#e5e7eb';
            
            Chart.defaults.color = textColor;
            Chart.defaults.font.family = "'Inter', 'sans-serif'";

            // Line Chart
            const trendCtx = document.getElementById('trendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_reverse($chartLabels)) !!},
                        datasets: [{
                            label: 'Total Dibayar (Rp)',
                            data: {!! json_encode(array_reverse($chartData)) !!},
                            borderColor: '#3b82f6', // blue-500
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#3b82f6',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                padding: 10,
                                titleFont: { size: 14 },
                                bodyFont: { size: 13 },
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) { label += ': '; }
                                        if (context.parsed.y !== null) {
                                            label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { font: { size: 12 } }
                            },
                            y: {
                                border: { dash: [4, 4], display: false },
                                grid: { color: gridColor, drawBorder: false },
                                ticks: {
                                    font: { size: 12 },
                                    callback: function(value, index, values) {
                                        if (value >= 1000000) return (value / 1000000) + ' Jt';
                                        if (value >= 1000) return (value / 1000) + ' Rb';
                                        return value;
                                    }
                                },
                                beginAtZero: true
                            }
                        },
                        interaction: { mode: 'nearest', axis: 'x', intersect: false }
                    }
                });
            }

            // Donut Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx && {!! array_sum($statusCounts) > 0 ? 'true' : 'false' !!}) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Lunas', 'Belum Lunas', 'Terlambat'],
                        datasets: [{
                            data: [
                                {{ $statusCounts['Lunas'] }},
                                {{ $statusCounts['Belum Lunas'] }},
                                {{ $statusCounts['Terlambat'] }}
                            ],
                            backgroundColor: [
                                '#10b981', // emerald-500
                                '#fb923c', // orange-400
                                '#ef4444'  // red-500
                            ],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                padding: 12,
                                bodyFont: { size: 14 }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-layouts::app>
