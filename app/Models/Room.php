<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    
    protected $fillable = [
        'id_penginapan',
        'tipe_kamar',
        'kapasitas',
        'harga',
        'fasilitas',
        'foto'
    ];

    protected $casts = [
        'foto' => 'array',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'id_penginapan', 'id_penginapan');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_kamar', 'id_kamar');
    }
}
