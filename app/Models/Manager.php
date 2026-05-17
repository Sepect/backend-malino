<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manager extends Model
{
    use HasFactory;

    protected $table = 'pengelola';
    protected $primaryKey = 'id_pengelola';
    
    protected $fillable = [
        'id_user',
        'nama_lengkap',
        'no_telepon',
        'nama_bank',
        'no_rekening',
        'nama_pemilik_rekening',
        'izin_usaha',
        'foto_profil',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'id_pengelola', 'id_pengelola');
    }
}
