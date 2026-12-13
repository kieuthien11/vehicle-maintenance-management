<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = VehicleType::query();
        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $isAll = $request->is_all;

        if ($isAll === 'true') {
            $vehicleTypes = $query->get();
            return response()->json([
                'data' => $vehicleTypes
            ]);
            
        } else {
            $vehicleTypes = $query->paginate(10);
            return response()->json($vehicleTypes);
        }

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        VehicleType::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $vehicleType = VehicleType::findOrFail($id);

        $vehicleType->name = $request->name;
        $vehicleType->description = $request->description;

        $vehicleType->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $vehicleType = VehicleType::findOrFail($id);

        $vehicleType->delete();

        return response()->json([], 204);
    }
}
