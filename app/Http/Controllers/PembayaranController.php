<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Kontrak;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with(['kontrak', 'penghuni', 'kamar']);
        
        if ($request->has('penghuni_id')) {
            $query->where('penghuni_id', $request->penghuni_id);
        }
        
        $pembayarans = $query->latest()->paginate(10);
        return view('pembayarans.index', compact('pembayarans'));
    }

    public function create(Request $request)
    {
        $kontraks = Kontrak::with(['penghuni', 'kamar'])->where('status', 'aktif')->get();
        $selectedKontrak = null;
        
        if ($request->has('kontrak_id')) {
            $selectedKontrak = Kontrak::with(['penghuni', 'kamar'])->find($request->kontrak_id);
        }

        return view('pembayarans.create', compact('kontraks', 'selectedKontrak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kontrak_id' => 'required|exists:kontraks,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
            'jumlah_bayar' => 'required|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
            'tanggal_bayar' => 'nullable|date',
            'status' => 'required|in:lunas,belum_lunas,terlambat',
            'metode_pembayaran' => 'nullable|string',
            'bukti_bayar' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $kontrak = Kontrak::findOrFail($validated['kontrak_id']);
        
        // Auto-fill relations based on kontrak
        $validated['penghuni_id'] = $kontrak->penghuni_id;
        $validated['kamar_id'] = $kontrak->kamar_id;
        
        // Compute total
        $denda = $validated['denda'] ?? 0;
        $validated['total_bayar'] = $validated['jumlah_bayar'] + $denda;
        
        // Generate Invoice Number INV-YYYYMMDD-RAND
        $validated['no_invoice'] = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        if ($request->hasFile('bukti_bayar')) {
            $validated['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        Pembayaran::create($validated);

        return redirect()->route('pembayarans.index')->with('success', 'Tagihan / Pembayaran berhasil dicatat. Invoice diterbitkan.');
    }

    public function show(Pembayaran $pembayaran)
    {
        // Authorization is handled by PembayaranPolicy via CheckRole or policies automatically
        Gate::authorize('view', $pembayaran);
        
        $pembayaran->load(['kontrak', 'penghuni', 'kamar']);
        return view('pembayarans.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        $kontraks = Kontrak::with(['penghuni', 'kamar'])->get(); // Include all contracts for context
        return view('pembayarans.edit', compact('pembayaran', 'kontraks'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
            'tanggal_bayar' => 'nullable|date|required_if:status,lunas',
            'status' => 'required|in:lunas,belum_lunas,terlambat',
            'metode_pembayaran' => 'nullable|string',
            'bukti_bayar' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $denda = $validated['denda'] ?? 0;
        $validated['total_bayar'] = $validated['jumlah_bayar'] + $denda;

        if ($request->hasFile('bukti_bayar')) {
            $validated['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        $pembayaran->update($validated);

        return redirect()->route('pembayarans.index')->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('pembayarans.index')->with('success', 'Tagihan / Pembayaran berhasil dihapus.');
    }

    public function invoice(Pembayaran $pembayaran)
    {
        Gate::authorize('view', $pembayaran);
        $pembayaran->load(['kontrak.fasilitasTambahan', 'penghuni', 'kamar']);
        return view('pembayarans.invoice', compact('pembayaran'));
    }

    public function myPembayaran()
    {
        $user = auth()->user();
        if ($user->role !== 'penghuni' || !$user->penghuni) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        $pembayarans = Pembayaran::where('penghuni_id', $user->penghuni->id)
            ->with(['kamar', 'kontrak'])
            ->latest('tahun')
            ->latest('bulan')
            ->paginate(10);
            
        return view('pembayarans.my_pembayaran', compact('pembayarans'));
    }

    public function myTagihan(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'penghuni' || !$user->penghuni) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        $query = Pembayaran::where('penghuni_id', $user->penghuni->id)
            ->whereIn('status', ['belum_lunas', 'terlambat'])
            ->with(['kamar', 'kontrak']);

        if ($request->has('kontrak')) {
            $query->where('kontrak_id', $request->kontrak);
        }

        $tagihans = $query->orderBy('tanggal_jatuh_tempo', 'asc')->get();
            
        return view('pembayarans.my_tagihan', compact('tagihans'));
    }
}
