<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $table = 'penginapan';
    protected $primaryKey = 'id_penginapan';
    
    protected $fillable = [
        'id_pengelola',
        'nama_penginapan',
        'deskripsi',
        'alamat_lengkap',
        'titik_koordinat',
        'foto'
    ];

    protected $casts = [
        'foto' => 'array',
    ];

    public function manager()
    {
        return $this->belongsTo(Manager::class, 'id_pengelola', 'id_pengelola');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'id_penginapan', 'id_penginapan');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'id_penginapan', 'id_penginapan');
    }
}
