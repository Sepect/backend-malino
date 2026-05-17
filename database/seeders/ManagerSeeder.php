<?php

namespace Database\Seeders;

use App\Models\Manager;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User Pengelola
        $user = User::create([
            'email' => 'pengelola@malino.com',
            'password' => Hash::make('password123'),
            'role' => 'pengelola',
        ]);

        // 2. Buat Data Profil Manager
        $manager = Manager::create([
            'id_user' => $user->id_user,
            'nama_lengkap' => 'Budi Santoso (Pengelola)',
            'no_telepon' => '081234567890',
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'izin_usaha' => 'izin_usaha/dummy_izin.pdf',
        ]);

        // 3. Buat Data Penginapan (Property)
        $property = Property::create([
            'id_pengelola' => $manager->id_pengelola,
            'nama_penginapan' => 'Villa Malino Indah',
            'deskripsi' => 'Villa eksklusif dengan pemandangan hutan pinus Malino yang sejuk dan asri.',
            'alamat_lengkap' => 'Jl. Pendidikan No. 12, Malino, Tinggimoncong, Gowa',
            'titik_koordinat' => '-5.253, 119.855',
        ]);

        // 4. Buat Data Kamar (Room)
        Room::create([
            'id_penginapan' => $property->id_penginapan,
            'tipe_kamar' => 'Standard Room',
            'kapasitas' => 2,
            'harga' => 350000,
            'fasilitas' => 'TV, Air Panas, Kipas Angin, Wi-Fi',
        ]);

        Room::create([
            'id_penginapan' => $property->id_penginapan,
            'tipe_kamar' => 'Family Suite',
            'kapasitas' => 4,
            'harga' => 750000,
            'fasilitas' => 'TV, Air Panas, Dapur Mini, Balkon, Wi-Fi',
        ]);
    }
}
