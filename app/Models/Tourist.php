<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tourist extends Model
{
    use HasFactory;

    protected $table = 'wisatawan';
    protected $primaryKey = 'id_wisatawan';
    
    protected $fillable = [
        'id_user',
        'nama_lengkap',
        'no_telepon',
        'kota_asal',
        'nik_ktp',
        'foto_ktp',
        'foto_profil',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_wisatawan', 'id_wisatawan');
    }
}
