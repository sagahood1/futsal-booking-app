<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'deskripsi',
        'harga_per_jam',
        'gambar',
        'status'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}