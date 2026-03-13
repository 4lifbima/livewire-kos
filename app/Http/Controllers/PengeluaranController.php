<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluarans = Pengeluaran::latest('tanggal')->latest()->paginate(15);
        
        $kategoriStats = Pengeluaran::select('kategori', \DB::raw('SUM(jumlah) as total'))
            ->groupBy('kategori')
            ->get();
            
        return view('pengeluarans.index', compact('pengeluarans', 'kategoriStats'));
    }

    public function create()
    {
        return view('pengeluarans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'deskripsi' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:listrik,air,internet,kebersihan,perbaikan,lainnya',
            'keterangan' => 'nullable|string',
            'bukti_struk' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('bukti_struk')) {
            $validated['bukti_struk'] = $request->file('bukti_struk')->store('bukti_struk', 'public');
        }

        Pengeluaran::create($validated);

        return redirect()->route('pengeluarans.index')->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('pengeluarans.show', compact('pengeluaran'));
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluarans.edit', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'deskripsi' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:listrik,air,internet,kebersihan,perbaikan,lainnya',
            'keterangan' => 'nullable|string',
            'bukti_struk' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('bukti_struk')) {
            $validated['bukti_struk'] = $request->file('bukti_struk')->store('bukti_struk', 'public');
        }

        $pengeluaran->update($validated);

        return redirect()->route('pengeluarans.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();
        return redirect()->route('pengeluarans.index')->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
