<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'ulasan';
    protected $primaryKey = 'id_ulasan';
    
    protected $fillable = [
        'id_reservasi',
        'id_penginapan',
        'id_wisatawan',
        'rating',
        'komentar',
        'tanggal_ulasan',
        'foto_ulasan'
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class, 'id_wisatawan', 'id_wisatawan');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'id_penginapan', 'id_penginapan');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_reservasi', 'id_reservasi');
    }
}
