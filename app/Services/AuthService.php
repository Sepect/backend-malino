<?php

namespace App\Services;

use App\Models\User;
use App\Models\Manager;
use App\Models\Tourist;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function registerManager(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'pengelola',
            ]);

            $izinPath = null;
            if (isset($data['izin_usaha'])) {
                $izinPath = $data['izin_usaha']->store('izin_usaha', 'public');
            }

            $manager = Manager::create([
                'id_user' => $user->id_user,
                'nama_lengkap' => $data['nama_lengkap'],
                'no_telepon' => $data['no_telepon'],
                'nama_bank' => $data['nama_bank'] ?? null,
                'no_rekening' => $data['no_rekening'] ?? null,
                'nama_pemilik_rekening' => $data['nama_pemilik_rekening'] ?? null,
                'izin_usaha' => $izinPath,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user'  => $user->load('manager'),
                'token' => $token,
            ];
        });
    }

    public function registerTourist($request): array
    {
        return \DB::transaction(function () use ($request) {
            $user = User::create([
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'wisatawan',
            ]);

            $fotoKtpPath = null;
            if ($request->hasFile('foto_ktp')) {
                $fotoKtpPath = $request->file('foto_ktp')->store('ktp', 'public');
            }

            Tourist::create([
                'id_user'      => $user->id_user,
                'nama_lengkap' => $request->nama_lengkap,
                'no_telepon'   => $request->no_telepon,
                'kota_asal'    => $request->kota_asal,
                'nik_ktp'      => $request->nik_ktp,
                'foto_ktp'     => $fotoKtpPath,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user'  => $user->load('tourist'),
                'token' => $token,
            ];
        });
    }

    public function login(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan tidak cocok dengan data kami.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user->load($user->role === 'pengelola' ? 'manager' : 'tourist'),
            'token' => $token
        ];
    }
}
