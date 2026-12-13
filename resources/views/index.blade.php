
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Welcome -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 id="welcome" class="text-2xl font-bold text-gray-800">
                    Xin chào!
                </h1>
                <p class="text-gray-500 mt-1">
                    Chào mừng bạn đến với hệ thống quản lý bảo trì phương tiện.
                </p>
            </div>
            <div class="text-sm text-gray-500">
                <i class="bi bi-calendar3 mr-1"></i>
                <span id="currentDate"></span>
            </div>
        </div>
    </div>

    <!-- ADMIN DASHBOARD -->
    <div id="adminDashboard" class="hidden space-y-6">

        <h2 class="text-lg font-semibold text-gray-800">
            Tổng quan hệ thống
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Khách hàng</p>
                        <h3 id="totalCustomers" class="text-3xl font-bold mt-2">0</h3>
                    </div>
                    <i class="bi bi-people text-3xl text-blue-500"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Phương tiện</p>
                        <h3 id="totalVehicles" class="text-3xl font-bold mt-2">0</h3>
                    </div>
                    <i class="bi bi-car-front text-3xl text-green-500"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Chờ bảo dưỡng</p>
                        <h3 id="pendingSchedules" class="text-3xl font-bold mt-2">0</h3>
                    </div>
                    <i class="bi bi-calendar-clock text-3xl text-yellow-500"></i>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Đã hoàn thành</p>
                        <h3 id="completedSchedules" class="text-3xl font-bold mt-2">0</h3>
                    </div>
                    <i class="bi bi-check-circle text-3xl text-purple-500"></i>
                </div>
            </div>

        </div>
    </div>

    <!-- CUSTOMER DASHBOARD -->
    <div id="customerDashboard" class="hidden space-y-6">

        <h2 class="text-lg font-semibold text-gray-800">
            Tổng quan phương tiện của tôi
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
                <p class="text-gray-500 text-sm">Phương tiện</p>
                <h3 id="myVehicles" class="text-3xl font-bold mt-2">0</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500">
                <p class="text-gray-500 text-sm">Chưa thực hiện</p>
                <h3 id="myPendingSchedules" class="text-3xl font-bold mt-2">0</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
                <p class="text-gray-500 text-sm">Đã hoàn thành</p>
                <h3 id="myCompletedSchedules" class="text-3xl font-bold mt-2">0</h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
                <p class="text-gray-500 text-sm">Sắp đến hạn</p>
                <h3 id="myUpcomingSchedules" class="text-3xl font-bold mt-2">0</h3>
            </div>

        </div>
    </div>

    <!-- RECENT SCHEDULES -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Lịch bảo dưỡng gần đây
            </h2>
            <a href="/maintenance-schedule"
               class="text-blue-600 hover:text-blue-800 text-sm">
                Xem tất cả
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Công việc</th>
                        <th class="px-4 py-3 text-left">Phương tiện</th>
                        <th class="px-4 py-3 text-left">Ngày bảo dưỡng</th>
                        <th class="px-4 py-3 text-left">Trạng thái</th>
                    </tr>
                </thead>
                <tbody id="recentSchedules" class="divide-y divide-gray-100">
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">
                            Đang tải dữ liệu...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PERSONAL INFORMATION -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-5">
            <i class="bi bi-person-circle mr-2"></i>
            Thông tin cá nhân
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <p class="text-sm text-gray-500">Họ và tên</p>
                <p id="fullname" class="font-medium text-gray-800 mt-1">-</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p id="email" class="font-medium text-gray-800 mt-1">-</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Vai trò</p>
                <p id="role" class="font-medium text-gray-800 mt-1">-</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Ngày tham gia</p>
                <p id="created_at" class="font-medium text-gray-800 mt-1">-</p>
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
document.addEventListener("DOMContentLoaded", async () => {

    const user = JSON.parse(localStorage.getItem("user") || "null");
    const token = localStorage.getItem("token");

    if (!user || !token) {
        window.location.href = "/login";
        return;
    }

    const formatNumber = value =>
        Number(value ?? 0).toLocaleString("vi-VN");

    const formatDate = value => {
        if (!value) return "-";
        const date = new Date(value);
        return date.toLocaleDateString("vi-VN");
    };

    const statusMap = {
        pending: {
            label: "Chưa thực hiện",
            className: "bg-yellow-100 text-yellow-700"
        },
        in_progress: {
            label: "Đang thực hiện",
            className: "bg-blue-100 text-blue-700"
        },
        completed: {
            label: "Đã hoàn thành",
            className: "bg-green-100 text-green-700"
        },
        cancelled: {
            label: "Đã hủy",
            className: "bg-red-100 text-red-700"
        }
    };

    // Thông tin cá nhân
    document.getElementById("welcome").innerText =
        `Xin chào, ${user.name}!`;

    document.getElementById("fullname").innerText = user.name ?? "-";
    document.getElementById("email").innerText = user.email ?? "-";
    document.getElementById("role").innerText =
        user.role === "admin" ? "Quản trị viên" : "Khách hàng";

    document.getElementById("created_at").innerText =
        formatDate(user.created_at);

    document.getElementById("currentDate").innerText =
        new Date().toLocaleDateString("vi-VN", {
            weekday: "long",
            year: "numeric",
            month: "long",
            day: "numeric"
        });

    // Hiển thị dashboard theo role
    if (user.role === "admin") {
        document.getElementById("adminDashboard").classList.remove("hidden");
    } else {
        document.getElementById("customerDashboard").classList.remove("hidden");
    }

    // Tải dữ liệu dashboard
    try {
        const response = await fetch("/api/dashboard", {
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + token
            }
        });

        if (response.status === 401) {
            localStorage.clear();
            window.location.href = "/login";
            return;
        }

        if (!response.ok) {
            throw new Error("Không thể tải dữ liệu dashboard");
        }

        const result = await response.json();
        const data = result.data ?? {};

        if (user.role === "admin") {
            document.getElementById("totalCustomers").innerText =
                formatNumber(data.total_customers);

            document.getElementById("totalVehicles").innerText =
                formatNumber(data.total_vehicles);

            document.getElementById("pendingSchedules").innerText =
                formatNumber(data.pending_schedules);

            document.getElementById("completedSchedules").innerText =
                formatNumber(data.completed_schedules);
        } else {
            document.getElementById("myVehicles").innerText =
                formatNumber(data.total_vehicles);

            document.getElementById("myPendingSchedules").innerText =
                formatNumber(data.pending_schedules);

            document.getElementById("myCompletedSchedules").innerText =
                formatNumber(data.completed_schedules);

            document.getElementById("myUpcomingSchedules").innerText =
                formatNumber(data.upcoming_schedules);
        }

        // Lịch bảo dưỡng gần đây
        const schedules = data.recent_schedules ?? [];
        const tbody = document.getElementById("recentSchedules");

        if (schedules.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-400">
                        Chưa có lịch bảo dưỡng.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = schedules.map(item => {
            const status = statusMap[item.status] ?? {
                label: item.status ?? "-",
                className: "bg-gray-100 text-gray-600"
            };

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${item.title ?? "-"}</td>
                    <td class="px-4 py-3">${item.vehicle?.name ?? "-"}</td>
                    <td class="px-4 py-3">${formatDate(item.scheduled_date)}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${status.className}">
                            ${status.label}
                        </span>
                    </td>
                </tr>
            `;
        }).join("");

    } catch (error) {
        console.error("Dashboard error:", error);
    }
});
</script>
@endsection
