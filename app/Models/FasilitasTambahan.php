<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasTambahan extends Model
{
    protected $fillable = [
        'kontrak_id', 'nama_fasilitas', 'biaya_per_bulan', 'status'
    ];

    public function kontrak()
    {
        return $this->belongsTo(Kontrak::class);
    }
}
