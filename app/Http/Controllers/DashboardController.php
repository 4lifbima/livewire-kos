<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'penghuni') {
            $penghuni = $user->penghuni;
            $kontrakAktif = $penghuni ? $penghuni->kontrakAktif()->with('kamar')->first() : null;
            
            // Tagihan belum lunas
            $totalTagihan = $penghuni ? Pembayaran::where('penghuni_id', $penghuni->id)
                ->where('status', 'belum_lunas')
                ->sum('total_bayar') : 0;
            
            // Data Grafik: 6 Bulan Terakhir riwayat tagihan
            $chartLabels = [];
            $chartData = [];
            
            if ($penghuni) {
                for ($i = 5; $i >= 0; $i--) {
                    $month = now()->subMonths($i);
                    $chartLabels[] = $month->translatedFormat('M Y');
                    $total = Pembayaran::where('penghuni_id', $penghuni->id)
                        ->whereMonth('tanggal_jatuh_tempo', $month->month)
                        ->whereYear('tanggal_jatuh_tempo', $month->year)
                        ->sum('total_bayar');
                    $chartData[] = $total;
                }
            }

            // Data untuk Donut/Pie: Status Pembayaran Keseluruhan
            $statusCounts = [
                'Lunas' => $penghuni ? Pembayaran::where('penghuni_id', $penghuni->id)->where('status', 'lunas')->count() : 0,
                'Belum Lunas' => $penghuni ? Pembayaran::where('penghuni_id', $penghuni->id)->where('status', 'belum_lunas')->count() : 0,
                'Terlambat' => $penghuni ? Pembayaran::where('penghuni_id', $penghuni->id)->where('status', 'terlambat')->count() : 0,
            ];

            return view('dashboardPenghuni', compact('kontrakAktif', 'totalTagihan', 'chartLabels', 'chartData', 'statusCounts'));
        }

        // --- Admin Dashboard Logic ---
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $penghuniAktif = Penghuni::where('status', 'aktif')->count();
        
        $pemasukanBulanIni = Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', date('m'))
            ->whereYear('tanggal_bayar', date('Y'))
            ->sum('total_bayar');
            
        return view('dashboard', compact(
            'totalKamar',
            'kamarTersedia',
            'penghuniAktif',
            'pemasukanBulanIni'
        ));
    }
}
