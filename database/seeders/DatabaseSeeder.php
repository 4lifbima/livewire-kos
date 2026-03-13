<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\User::factory()->create([
            'name' => 'Admin Kos',
            'email' => 'admin@kos.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        
        // Create a specific Penghuni for User testing
        $userPenghuni = \App\Models\User::factory()->create([
            'name' => 'Budi Penghuni',
            'email' => 'penghuni@kos.com',
            'password' => bcrypt('password'),
            'role' => 'penghuni',
        ]);
        
        // Create sample kamar
        $kamars = \App\Models\Kamar::factory(10)->create();
        
        // Create predefined Penghuni
        $penghuniTest = \App\Models\Penghuni::factory()->create([
            'nama_lengkap' => $userPenghuni->name,
            'nik' => '3201010101010001',
            'user_id' => $userPenghuni->id,
        ]);
        
        // Create sample kontrak for predefined Penghuni
        $kontrakTest = \App\Models\Kontrak::factory()->create([
            'penghuni_id' => $penghuniTest->id,
            'kamar_id' => $kamars->first()->id,
            'status' => 'aktif',
        ]);
        
        // Create array of Pembayaran for predefined Penghuni
        \App\Models\Pembayaran::factory(3)->create([
            'kontrak_id' => $kontrakTest->id,
            'penghuni_id' => $penghuniTest->id,
            'kamar_id' => $kamars->first()->id,
            'status' => 'lunas'
        ]);
        
        \App\Models\Pembayaran::factory()->create([
            'kontrak_id' => $kontrakTest->id,
            'penghuni_id' => $penghuniTest->id,
            'kamar_id' => $kamars->first()->id,
            'status' => 'belum_lunas'
        ]);
        
        // Create other sample penghuni
        \App\Models\Penghuni::factory(19)->create();
        
        // Create other sample kontrak
        \App\Models\Kontrak::factory(14)->create();
        
        // Create other sample pembayaran
        \App\Models\Pembayaran::factory(46)->create();
    }
}
