<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghunis = Penghuni::latest()->paginate(10);
        return view('penghunis.index', compact('penghunis'));
    }

    public function create()
    {
        return view('penghunis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:penghunis,nik|max:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'pekerjaan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat_asal' => 'required|string',
            'foto_ktp' => 'nullable|image|max:2048',
            'buat_akun' => 'nullable|boolean',
            'email' => 'nullable|required_if:buat_akun,1|email|unique:users,email',
        ]);

        // Upload KTP if any
        if ($request->hasFile('foto_ktp')) {
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp_penghuni', 'public');
        }

        $userId = null;
        if ($request->boolean('buat_akun')) {
            $password = Str::random(8); // Auto generate simple password
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => Hash::make($password),
                'role' => 'penghuni',
            ]);
            $userId = $user->id;
        }

        $penghuni = Penghuni::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'nik' => $validated['nik'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'pekerjaan' => $validated['pekerjaan'],
            'no_hp' => $validated['no_hp'],
            'alamat_asal' => $validated['alamat_asal'],
            'foto_ktp' => $validated['foto_ktp'] ?? null,
            'status' => 'aktif',
            'user_id' => $userId,
        ]);

        $msg = 'Penghuni berhasil ditambahkan.';
        if ($userId) {
            $msg .= ' Akun berhasil dibuat dengan password: ' . $password;
        }

        return redirect()->route('penghunis.index')->with('success', $msg);
    }

    public function show(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kontraks.kamar', 'pembayarans' => function($q) {
            $q->latest('tanggal_jatuh_tempo')->take(5);
        }]);
        return view('penghunis.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghunis.edit', compact('penghuni'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:penghunis,nik,' . $penghuni->id . '|max:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'pekerjaan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat_asal' => 'required|string',
            'foto_ktp' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp_penghuni', 'public');
        }

        $penghuni->update($validated);

        return redirect()->route('penghunis.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        $penghuni->delete();
        return redirect()->route('penghunis.index')->with('success', 'Penghuni berhasil dihapus.');
    }

    public function aktivasi(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'status' => 'required|in:aktif,tidak_aktif'
        ]);
        
        $penghuni->update(['status' => $validated['status']]);
        
        return back()->with('success', 'Status penghuni berhasil diperbarui.');
    }
}
