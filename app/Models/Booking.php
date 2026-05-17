<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    
    protected $fillable = [
        'id_kamar',
        'id_wisatawan',
        'tgl_checkin',
        'tgl_checkout',
        'total_harga',
        'lama_reservasi',
        'status_reservasi'
    ];

    public function tourist()
    {
        return $this->belongsTo(Tourist::class, 'id_wisatawan', 'id_wisatawan');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'id_kamar', 'id_kamar');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'id_reservasi', 'id_reservasi');
    }
}
