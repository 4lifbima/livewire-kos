<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', date('n'));
        $tahun = $request->get('tahun', date('Y'));
        
        // Pemasukan: Hanya ambil pembayaran yang lunas pada bulan terpilih
        $pemasukans = Pembayaran::where('status', 'lunas')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->with(['penghuni', 'kamar'])
            ->get();
            
        $totalPemasukan = $pemasukans->sum('total_bayar');

        // Pengeluaran: Ambil pengeluaran pada bulan dan tahun terpilih
        $pengeluarans = Pengeluaran::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();
            
        $totalPengeluaran = $pengeluarans->sum('jumlah');

        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $pengeluaranKategori = Pengeluaran::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->select('kategori', \DB::raw('SUM(jumlah) as total'))
            ->groupBy('kategori')
            ->get();

        return view('laporans.index', compact(
            'bulan', 
            'tahun',
            'pemasukans', 
            'totalPemasukan', 
            'pengeluarans', 
            'totalPengeluaran',
            'labaBersih',
            'pengeluaranKategori'
        ));
    }
}
