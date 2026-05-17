<?php

namespace App\Services\Manager;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileService
{
    public function updateProfile(User $user, array $data)
    {
        $manager = $user->manager;

        $managerData = [];
        if (isset($data['nama_lengkap'])) $managerData['nama_lengkap'] = $data['nama_lengkap'];
        if (isset($data['no_telepon'])) $managerData['no_telepon'] = $data['no_telepon'];

        // Simpan foto profil jika ada file yang dikirim
        if (isset($data['foto_profil'])) {
            $path = $data['foto_profil']->store('profil', 'public');
            $managerData['foto_profil'] = $path;
        }

        // Simpan izin usaha jika ada file yang dikirim
        if (isset($data['izin_usaha'])) {
            $path = $data['izin_usaha']->store('izin_usaha', 'public');
            $managerData['izin_usaha'] = $path;
        }

        if (!empty($managerData)) {
            $manager->update($managerData);
        }

        return $user->load('manager');
    }

    public function updatePassword(User $user, array $data)
    {
        if (!Hash::check($data['old_password'], $user->password)) {
            throw ValidationException::withMessages([
                'old_password' => ['Kata sandi lama tidak sesuai.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($data['new_password'])
        ]);

        return true;
    }

    public function updateBankInfo(User $user, array $data)
    {
        $manager = $user->manager;
        
        $manager->update([
            'nama_bank'              => $data['nama_bank'] ?? $manager->nama_bank,
            'no_rekening'            => $data['no_rekening'] ?? $manager->no_rekening,
            'nama_pemilik_rekening'  => $data['nama_pemilik_rekening'] ?? $manager->nama_pemilik_rekening,
        ]);

        return $manager;
    }
}
