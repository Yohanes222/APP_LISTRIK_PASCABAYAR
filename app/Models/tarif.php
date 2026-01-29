<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tarif extends Model
{
    use HasFactory;

    protected $table = 'tarifs';
    protected $guarded = ['id'];

    public function pelanggan()
    {
        return $this->hasMany(pelanggan::class, 'id_tarif');
    }
}
