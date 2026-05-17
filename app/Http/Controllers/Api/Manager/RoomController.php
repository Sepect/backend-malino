<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Manager\StoreRoomRequest;
use App\Http\Requests\Api\Manager\UpdateRoomRequest;
use App\Models\Property;
use App\Models\Room;
use App\Services\Manager\RoomService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    protected $roomService;

    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    public function index(Request $request, $propertyId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $property = Property::where('id_pengelola', $managerId)->findOrFail($propertyId);
        
        return response()->json(['data' => $property->rooms]);
    }

    public function store(StoreRoomRequest $request, $propertyId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        Property::where('id_pengelola', $managerId)->findOrFail($propertyId);

        $data = $request->validated();
        $data['id_penginapan'] = $propertyId;

        $room = $this->roomService->createRoom($data);

        return response()->json([
            'message' => 'Kamar berhasil ditambahkan',
            'data' => $room
        ], 201);
    }

    public function show(Request $request, Room $room)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($room->property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        return response()->json(['data' => $room]);
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($room->property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $updated = $this->roomService->updateRoom($room, $request->validated());

        return response()->json([
            'message' => 'Kamar berhasil diperbarui',
            'data' => $updated
        ]);
    }

    public function destroy(Request $request, Room $room)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($room->property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $this->roomService->deleteRoom($room);

        return response()->json(['message' => 'Kamar berhasil dihapus']);
    }
}
