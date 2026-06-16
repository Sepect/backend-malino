<?php

namespace App\Http\Controllers\Api\Tourist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // GET /tourist/profile
    public function show(Request $request)
    {
        return response()->json([
            'data' => $request->user()->load('tourist'),
        ]);
    }

    // POST /tourist/profile (dengan _method=PUT untuk file upload)
    // PUT /tourist/profile
    public function update(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'sometimes|string|max:255',
            'no_telepon'   => 'sometimes|string|max:20',
            'kota_asal'    => 'sometimes|string|max:100',
            'nik_ktp'      => 'sometimes|string|max:20',
            'foto_profil'  => 'sometimes|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $tourist = $request->user()->tourist;
        if (!$tourist) {
            return response()->json(['message' => 'Profil wisatawan tidak ditemukan.'], 404);
        }

        $data = $request->only(['nama_lengkap', 'no_telepon', 'kota_asal', 'nik_ktp']);

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        }

        $tourist->update($data);

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'data'    => $request->user()->load('tourist'),
        ]);
    }
}
