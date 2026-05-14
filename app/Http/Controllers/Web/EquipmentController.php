<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipments = Equipment::latest()->paginate(10);
        return view('dashboard.equipment.index', compact('equipments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:equipments',
            'condition' => 'required|in:good,maintenance,broken',
        ]);

        Equipment::create($validated);
        return redirect()->back()->with('success', 'Equipment added successfully.');
    }
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:equipments,serial_number,' . $equipment->id,
            'condition' => 'required|in:good,maintenance,broken',
            'status' => 'required|in:available,borrowed'
        ]);

        $equipment->update($validated);
        return redirect()->back()->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->back()->with('success', 'Equipment deleted successfully.');
    }
}
