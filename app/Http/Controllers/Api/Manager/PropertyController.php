<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Manager\StorePropertyRequest;
use App\Http\Requests\Api\Manager\UpdatePropertyRequest;
use App\Models\Property;
use App\Services\Manager\PropertyService;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    protected $propertyService;

    public function __construct(PropertyService $propertyService)
    {
        $this->propertyService = $propertyService;
    }

    public function index(Request $request)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $properties = $this->propertyService->getAllForManager($managerId);

        return response()->json(['data' => $properties]);
    }

    public function store(StorePropertyRequest $request)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $property = $this->propertyService->createProperty($managerId, $request->validated());

        return response()->json([
            'message' => 'Penginapan berhasil ditambahkan',
            'data' => $property
        ], 201);
    }

    public function show(Request $request, Property $property)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $property->load('rooms');
        return response()->json(['data' => $property]);
    }

    public function update(UpdatePropertyRequest $request, Property $property)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $updated = $this->propertyService->updateProperty($property, $request->validated());

        return response()->json([
            'message' => 'Penginapan berhasil diperbarui',
            'data' => $updated
        ]);
    }

    public function destroy(Request $request, Property $property)
    {
        $managerId = $request->user()->manager->id_pengelola;
        if ($property->id_pengelola !== $managerId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $this->propertyService->deleteProperty($property);

        return response()->json(['message' => 'Penginapan berhasil dihapus']);
    }
}
