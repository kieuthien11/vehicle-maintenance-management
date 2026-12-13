<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $request->user_id;

        $query = Vehicle::query()->with('vehicleType');
                
        if ($userId) {
            $query = $query->where('user_id', $userId);

            $vehicles = $query->get();
            return response()->json($vehicles);
        } else {
            $query = $query->where('user_id', $user->id);
            if ($request->keyword) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            }
            $vehicles = $query->orderBy('created_at', 'desc')->paginate(10);
            return response()->json($vehicles);
        }

    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'license_plate' => ['required', 'string'],
            'brand' => ['required', 'string'],
            'model' => ['required', 'string'],
            'manufacture_year' => ['required', 'string'],
            'color' => ['required', 'string'],
        ]);

        Vehicle::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'vehicle_type_id' => $data['vehicle_type_id'],
            'license_plate' => $data['license_plate'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'manufacture_year' => $data['manufacture_year'],
            'color' => $data['color'],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'license_plate' => ['required', 'string'],
            'brand' => ['required', 'string'],
            'model' => ['required', 'string'],
            'manufacture_year' => ['required', 'string'],
            'color' => ['required', 'string'],
        ]);

        $vehicle = Vehicle::findOrFail($id);

        $vehicle->name = $request->name;
        $vehicle->vehicle_type_id = $request->vehicle_type_id;
        $vehicle->license_plate = $request->license_plate;
        $vehicle->brand = $request->brand;
        $vehicle->model = $request->model;
        $vehicle->manufacture_year = $request->manufacture_year;
        $vehicle->color = $request->color;

        $vehicle->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $vehicle->delete();

        return response()->json([], 204);
    }
}
