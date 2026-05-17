<?php

namespace App\Services\Manager;

use App\Models\Property;

class PropertyService
{
    public function getAllForManager($managerId)
    {
        return Property::where('id_pengelola', $managerId)
            ->withCount('rooms')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function createProperty($managerId, array $data)
    {
        $photoPaths = null;
        if (isset($data['foto']) && is_array($data['foto'])) {
            $photoPaths = [];
            foreach ($data['foto'] as $photo) {
                $photoPaths[] = $photo->store('properties', 'public');
            }
        }

        return Property::create([
            'id_pengelola' => $managerId,
            'nama_penginapan' => $data['nama_penginapan'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'alamat_lengkap' => $data['alamat_lengkap'] ?? null,
            'titik_koordinat' => $data['titik_koordinat'] ?? null,
            'foto' => $photoPaths,
        ]);
    }

    public function getPropertyById($id, $managerId)
    {
        return Property::where('id_pengelola', $managerId)->findOrFail($id);
    }

    public function updateProperty(Property $property, array $data)
    {
        // Mulai dari foto yang dipertahankan (existing_foto dari frontend)
        // Jika tidak ada existing_foto dikirim, kosongkan (berarti semua foto dihapus)
        $photoPaths = $data['existing_foto'] ?? [];

        // Tambahkan foto baru yang diupload
        if (isset($data['foto']) && is_array($data['foto'])) {
            foreach ($data['foto'] as $photo) {
                $photoPaths[] = $photo->store('properties', 'public');
            }
        }

        $updateData = [
            'nama_penginapan' => $data['nama_penginapan'] ?? $property->nama_penginapan,
            'deskripsi'       => $data['deskripsi'] ?? $property->deskripsi,
            'alamat_lengkap'  => $data['alamat_lengkap'] ?? $property->alamat_lengkap,
            'titik_koordinat' => $data['titik_koordinat'] ?? $property->titik_koordinat,
            'foto'            => array_values($photoPaths),
        ];

        $property->update($updateData);
        return $property->fresh();
    }

    public function deleteProperty(Property $property)
    {
        $property->delete();
    }
}
