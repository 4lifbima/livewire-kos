<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::latest()->paginate(10);
        return view('kamars.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|unique:kamars,nomor_kamar',
            'tipe' => 'required|string|in:Standar,VIP,Keluarga',
            'harga_per_bulan' => 'required|numeric|min:0',
            'status' => 'required|string|in:tersedia,terisi,perbaikan',
            'fasilitas' => 'nullable|string',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        Kamar::create($validated);

        return redirect()->route('kamars.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('kontraks.penghuni');
        return view('kamars.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('kamars.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->request->all(); // Or validate strictly
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe' => 'required|string|in:Standar,VIP,Keluarga',
            'harga_per_bulan' => 'required|numeric|min:0',
            'status' => 'required|string|in:tersedia,terisi,perbaikan',
            'fasilitas' => 'nullable|string',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $kamar->update($validated);

        return redirect()->route('kamars.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();
        return redirect()->route('kamars.index')->with('success', 'Kamar berhasil dihapus.');
    }

    public function updateStatus(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:tersedia,terisi,perbaikan',
        ]);

        $kamar->update($validated);

        return back()->with('success', 'Status kamar berhasil diperbarui.');
    }
}
