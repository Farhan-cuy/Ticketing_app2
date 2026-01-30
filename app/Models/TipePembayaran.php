<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipePembayaran extends Model
{
    protected $table = 'tipe_pembayarans';

    protected $fillable = [
        'nama',
        'deskripsi'
        ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'tipe_pembayaran_id');
    }
}
