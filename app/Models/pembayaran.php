<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pembayaran extends Model
{
    use HasFactory;


    protected $table = 'pembayarans';
    protected $guarded = ['id'];

    public function tagihan()
    {
        return $this->belongsTo(tagihan::class, 'id_tagihan', 'id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class, 'id_pelanggan');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}