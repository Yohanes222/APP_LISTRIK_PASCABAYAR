<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihans';
    protected $guarded = ['id'];
    protected $casts = ['tanggal_upload' => 'datetime',];

    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class, 'id_pelanggan', 'id');
    }

    public function penggunaan()
    {
        return $this->belongsTo(penggunaan::class, 'id_penggunaan', 'id');
    }

    public function pembayaran()
    {
        return $this->hasOne(pembayaran::class, 'id_tagihan', 'id');
    }
}
