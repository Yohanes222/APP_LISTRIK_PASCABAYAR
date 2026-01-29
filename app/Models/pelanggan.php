<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class pelanggan extends Authenticatable
{
    use HasFactory;

    protected $table = 'pelanggans';
    protected $guarded = ['id'];

    public function tarif()
    {
        return $this->belongsTo(tarif::class, 'id_tarif', 'id');
    }

    public function pembayaran()
    {
        return $this->hasMany(pembayaran::class, 'id_pelanggan');
    }

    public function tagihan()
    {
        return $this->hasMany(tagihan::class, 'id_pelanggan');
    }

    public function penggunaan()
    {
        return $this->hasMany(penggunaan::class, 'id_pelanggan');
    }
}
