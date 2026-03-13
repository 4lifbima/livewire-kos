<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use App\Models\Penghuni;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KontrakController extends Controller
{
    public function index()
    {
        $kontraks = Kontrak::with(['penghuni', 'kamar'])->latest()->paginate(10);
        return view('kontraks.index', compact('kontraks'));
    }

    public function create(Request $request)
    {
        $penghunis = Penghuni::where('status', 'aktif')->get();
        // Hanya ambil kamar yang masih tersedia atau kamar yang sedang ditunjuk
        $kamars = Kamar::where('status', 'tersedia')->get();
        
        $selectedPenghuni = $request->get('penghuni_id');
        $selectedKamar = $request->get('kamar_id');

        return view('kontraks.create', compact('penghunis', 'kamars', 'selectedPenghuni', 'selectedKamar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penghuni_id' => 'required|exists:penghunis,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'harga_sepakatan' => 'required|numeric|min:0',
            'deposit' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $validated['status'] = 'aktif';

        // Create transaction to make sure both operations succeed
        \DB::transaction(function () use ($validated) {
            $kontrak = Kontrak::create($validated);
            
            // Update kamar status
            $kamar = Kamar::find($validated['kamar_id']);
            $kamar->update(['status' => 'terisi']);
        });

        return redirect()->route('kontraks.index')->with('success', 'Kontrak sewa kamar berhasil dibuat.');
    }

    public function show(Kontrak $kontrak)
    {
        $kontrak->load(['penghuni', 'kamar', 'pembayarans', 'fasilitasTambahan']);
        return view('kontraks.show', compact('kontrak'));
    }

    public function edit(Kontrak $kontrak)
    {
        // On edit, we only allow updating financials or notes, not the target entities directly
        // to prevent data inconsistencies. For change room, it should be a terminate + new contract
        return view('kontraks.edit', compact('kontrak'));
    }

    public function update(Request $request, Kontrak $kontrak)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'harga_sepakatan' => 'required|numeric|min:0',
            'deposit' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,selesai,bermasalah',
            'catatan' => 'nullable|string',
        ]);

        \DB::transaction(function () use ($validated, $kontrak) {
            $oldStatus = $kontrak->status;
            $kontrak->update($validated);

            // Handle room availability if contract ends
            if ($oldStatus === 'aktif' && in_array($validated['status'], ['selesai', 'bermasalah'])) {
                $kontrak->kamar->update(['status' => 'tersedia']);
            } elseif ($oldStatus !== 'aktif' && $validated['status'] === 'aktif') {
                $kontrak->kamar->update(['status' => 'terisi']);
            }
        });

        return redirect()->route('kontraks.index')->with('success', 'Kontrak berhasil diperbarui.');
    }

    public function destroy(Kontrak $kontrak)
    {
        \DB::transaction(function () use ($kontrak) {
            if ($kontrak->status === 'aktif') {
                $kontrak->kamar->update(['status' => 'tersedia']);
            }
            $kontrak->delete();
        });

        return redirect()->route('kontraks.index')->with('success', 'Kontrak berhasil dihapus.');
    }

    public function perpanjang(Kontrak $kontrak)
    {
        return view('kontraks.perpanjang', compact('kontrak'));
    }

    public function terminate(Request $request, Kontrak $kontrak)
    {
        // Action to quickly terminate a contract
        $validated = $request->validate([
            'catatan' => 'required|string',
            'alasan' => 'required|in:selesai,bermasalah'
        ]);

        \DB::transaction(function () use ($kontrak, $validated) {
            $kontrak->update([
                'status' => $validated['alasan'],
                'tanggal_selesai' => Carbon::now(),
                'catatan' => $kontrak->catatan . "\n\nTerminated (" . Carbon::now()->format('d/m/Y') . "): " . $validated['catatan']
            ]);

            $kontrak->kamar->update(['status' => 'tersedia']);
        });

        return redirect()->route('kontraks.index')->with('success', 'Kontrak berhasil diakhiri.');
    }

    public function myKontrak()
    {
        $user = auth()->user();
        
        if ($user->role !== 'penghuni' || !$user->penghuni) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        $kontraks = Kontrak::where('penghuni_id', $user->penghuni->id)
            ->with(['kamar'])
            ->latest()
            ->paginate(10);
            
        return view('kontraks.my_kontrak', compact('kontraks'));
    }
}
