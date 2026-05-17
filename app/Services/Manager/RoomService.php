<?php

namespace App\Services\Manager;

use App\Models\Room;

class RoomService
{
    public function createRoom(array $data)
    {
        $photoPaths = null;
        if (isset($data['foto']) && is_array($data['foto'])) {
            $photoPaths = [];
            foreach ($data['foto'] as $photo) {
                $photoPaths[] = $photo->store('rooms', 'public');
            }
        }

        return Room::create([
            'id_penginapan' => $data['id_penginapan'],
            'tipe_kamar' => $data['tipe_kamar'],
            'kapasitas' => $data['kapasitas'],
            'harga' => $data['harga'],
            'fasilitas' => $data['fasilitas'] ?? null,
            'foto' => $photoPaths,
        ]);
    }

    public function updateRoom(Room $room, array $data)
    {
        // Mulai dari foto yang dipertahankan (existing_foto dari frontend)
        $photoPaths = $data['existing_foto'] ?? [];

        // Tambahkan foto baru yang diupload
        if (isset($data['foto']) && is_array($data['foto'])) {
            foreach ($data['foto'] as $photo) {
                $photoPaths[] = $photo->store('rooms', 'public');
            }
        }

        $updateData = [
            'tipe_kamar' => $data['tipe_kamar'] ?? $room->tipe_kamar,
            'kapasitas'  => $data['kapasitas'] ?? $room->kapasitas,
            'harga'      => $data['harga'] ?? $room->harga,
            'fasilitas'  => $data['fasilitas'] ?? $room->fasilitas,
            'foto'       => array_values($photoPaths),
        ];

        $room->update($updateData);
        return $room->fresh();
    }

    public function deleteRoom(Room $room)
    {
        $room->delete();
    }
}
