<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    
    protected $fillable = [
        'id_reservasi',
        'tgl_bayar',
        'bukti_transfer'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_reservasi', 'id_reservasi');
    }
}
