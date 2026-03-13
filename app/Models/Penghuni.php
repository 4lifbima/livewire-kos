<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penghuni extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap', 'nik', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'pekerjaan', 'no_hp', 'alamat_asal',
        'foto_ktp', 'status', 'user_id'
    ];
    
    protected $casts = [
        'tanggal_lahir' => 'date'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function kontraks()
    {
        return $this->hasMany(Kontrak::class);
    }
    
    public function kontrakAktif()
    {
        return $this->hasOne(Kontrak::class)->where('status', 'aktif');
    }
    
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
