<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceScheduleController extends Controller
{
    public function __construct()
    {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = MaintenanceSchedule::query()
            ->with(['vehicle', 'vehicle.user']);

        if ($user->role !== 'admin') {
            $query = $query->whereHas('vehicle', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        };

        if ($request->keyword) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($keyword) {
                        $vehicleQuery->where('name', 'like', '%' . $keyword . '%');
                    });
            });
        }

        // Lọc theo khách hàng
        if ($user->role === 'admin' && $request->filled('user_id')) {
            $query->whereHas('vehicle', function ($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        $data = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($data);

    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'vehicle_id' => 'required|exists:vehicles,id',
            'description' => ['required', 'string'],
            'scheduled_date' => ['required', 'string'],
            'completed_date' => ['nullable', 'string'],
            'odometer' => ['required', 'integer'],
            'estimated_cost' => ['nullable', 'integer'],
            'actual_cost' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
        ]);

        MaintenanceSchedule::create([
            'vehicle_id' => $data['vehicle_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'scheduled_date' => $data['scheduled_date'],
            'completed_date' => $data['completed_date'],
            'odometer' => $data['odometer'],
            'estimated_cost' => $data['estimated_cost'],
            'actual_cost' => $data['actual_cost'],
            'notes' => $data['notes'],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'vehicle_id' => 'required|exists:vehicles,id',
            'description' => ['required', 'string'],
            'scheduled_date' => ['required', 'string'],
            'completed_date' => ['nullable', 'string'],
            'odometer' => ['required', 'integer'],
            'estimated_cost' => ['nullable', 'integer'],
            'actual_cost' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
        ]);

        $object = MaintenanceSchedule::findOrFail($id);

        if ($user->role !== 'admin' && $object->status !== 'pending') {
            return response()->json(['message' => 'Trạng thái không hợp lệ'], 422);
        }
        
        $object->title = $request->title;
        $object->vehicle_id = $request->vehicle_id;
        $object->description = $request->description;
        $object->scheduled_date = $request->scheduled_date;
        $object->completed_date = $request->completed_date;
        $object->odometer = $request->odometer;
        $object->estimated_cost = $request->estimated_cost;
        $object->actual_cost = $request->actual_cost;
        $object->notes = $request->notes;

        if ($user->role === 'admin' && $request->status) {
            $object->status = $request->status;
        }
        $object->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $object = MaintenanceSchedule::findOrFail($id);

        $object->delete();

        return response()->json([], 204);
    }
}
