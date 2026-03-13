<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kontrak extends Model
{
    use HasFactory;

    protected $fillable = [
        'penghuni_id', 'kamar_id', 'tanggal_mulai', 
        'tanggal_selesai', 'harga_sepakatan', 'deposit', 
        'status', 'catatan'
    ];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date'
    ];
    
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
    
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
    
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
    
    public function fasilitasTambahan()
    {
        return $this->hasMany(FasilitasTambahan::class);
    }
}
