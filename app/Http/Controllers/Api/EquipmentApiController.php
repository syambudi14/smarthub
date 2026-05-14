<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;

class EquipmentApiController extends Controller
{
    public function index()
    {
        $equipments = Equipment::all();
        
        return response()->json([
            'success' => true,
            'message' => 'Data inventaris peralatan berhasil diambil',
            'data' => $equipments
        ]);
    }

    public function show($id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Peralatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail peralatan berhasil diambil',
            'data' => $equipment
        ]);
    }
}
