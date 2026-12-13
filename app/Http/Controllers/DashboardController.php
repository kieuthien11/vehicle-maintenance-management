<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\MaintenanceSchedule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $today = Carbon::today()->toDateString();

        // Query lịch bảo dưỡng
        $scheduleQuery = MaintenanceSchedule::query();

        // Admin: xem toàn bộ dữ liệu
        if ($user->role === 'admin') {

            $totalCustomers = User::where('role', 'guest')->count();

            $totalVehicles = Vehicle::count();

            $scheduleQuery->with([
                'vehicle:id,name,user_id'
            ]);

        } else {

            // Customer: chỉ xem dữ liệu phương tiện của mình
            $totalCustomers = null;

            $totalVehicles = Vehicle::where(
                'user_id',
                $user->id
            )->count();

            $scheduleQuery->whereHas('vehicle', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with([
                'vehicle:id,name,user_id'
            ]);
        }

        // Thống kê lịch bảo dưỡng
        $pendingSchedules = (clone $scheduleQuery)
            ->where('status', 'pending')
            ->count();

        $completedSchedules = (clone $scheduleQuery)
            ->where('status', 'completed')
            ->count();

        // Lịch sắp đến hạn:
        // Ngày bảo dưỡng từ hôm nay trở đi,
        // trạng thái pending hoặc in_progress
        $upcomingSchedules = (clone $scheduleQuery)
            ->whereDate('scheduled_date', '>=', $today)
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();

        // 5 lịch bảo dưỡng gần đây
        $recentSchedules = (clone $scheduleQuery)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'message' => 'Lấy dữ liệu dashboard thành công',

            'data' => [
                'total_customers' => $totalCustomers,

                'total_vehicles' => $totalVehicles,

                'pending_schedules' => $pendingSchedules,

                'completed_schedules' => $completedSchedules,

                'upcoming_schedules' => $upcomingSchedules,

                'recent_schedules' => $recentSchedules,
            ]
        ]);
    }
}
