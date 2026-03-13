<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice', 'kontrak_id', 'penghuni_id', 'kamar_id',
        'bulan', 'tahun', 'jumlah_bayar', 'denda', 'total_bayar',
        'tanggal_bayar', 'tanggal_jatuh_tempo', 'status',
        'metode_pembayaran', 'bukti_bayar', 'keterangan'
    ];
    
    protected $casts = [
        'tanggal_bayar' => 'date',
        'tanggal_jatuh_tempo' => 'date'
    ];
    
    public function kontrak()
    {
        return $this->belongsTo(Kontrak::class);
    }
    
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
    
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}
