<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = ['name', 'description'];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }
}
