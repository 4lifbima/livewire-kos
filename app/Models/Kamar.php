<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_kamar', 'tipe', 'harga_per_bulan', 
        'status', 'fasilitas', 'kapasitas', 'deskripsi'
    ];
    
    public function kontraks()
    {
        return $this->hasMany(Kontrak::class);
    }
    
    public function penghuniAktif()
    {
        return $this->hasOneThrough(
            Penghuni::class,
            Kontrak::class,
            'kamar_id',
            'id',
            'id',
            'penghuni_id'
        )->where('kontraks.status', 'aktif');
    }
}
