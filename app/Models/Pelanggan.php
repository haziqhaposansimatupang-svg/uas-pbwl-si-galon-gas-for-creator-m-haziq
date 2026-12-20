<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';

    protected $fillable = [
        'kode_pelanggan',
        'nama',
        'no_hp',
        'alamat',
        'status_langganan',
    ];

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id');
    }
}
