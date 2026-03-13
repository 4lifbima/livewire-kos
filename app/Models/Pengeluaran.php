<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $fillable = [
        'no_transaksi', 'tanggal', 'kategori', 
        'deskripsi', 'jumlah', 'bukti_nota', 'catatan'
    ];
    
    protected $casts = [
        'tanggal' => 'date'
    ];
}
