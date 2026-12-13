@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Danh sách lịch bảo dưỡng</h2>

    {{-- Nút tạo mới --}}
    <div class="mb-6 text-right">
        <button type="button"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow inline-block"
            data-bs-toggle="modal" data-bs-target="#createUserModal">
            + Tạo mới
        </button>
    </div>

    {{-- Search and Filter --}}
    <div class="mb-6 flex flex-col md:flex-row gap-4 items-center">

        {{-- Tìm kiếm --}}
        <input
            type="text"
            placeholder="Tìm kiếm..."
            class="px-4 py-2 border border-gray-300 rounded-lg w-full md:w-1/3"
            id="searchInput"
            value="{{ request('keyword') }}"
        />

        {{-- Filter khách hàng: chỉ Admin --}}
        <div id="customerFilterWrapper" class="w-full md:w-1/3 hidden">
            <select
                id="customerFilter"
                class="px-4 py-2 border border-gray-300 rounded-lg w-full">
                <option value="">-- Tất cả khách hàng --</option>
            </select>
        </div>

    </div>

    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel"
     aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">
                        Tạo lịch bảo dưỡng
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <form id="createUserForm">
                    @csrf

                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- Khách hàng: Chỉ Admin mới nhìn thấy -->
                            <div class="col-md-12" id="customerField" style="display: none;">
                                <label for="customer_id" class="form-label">
                                    Khách hàng <span class="text-danger">*</span>
                                </label>

                                <select name="customer_id" id="customer_id"
                                        class="form-select">
                                    <option value="">-- Chọn khách hàng --</option>
                                </select>

                                <p id="error-customer_id" class="text-danger small hidden"></p>
                            </div>

                            <!-- Phương tiện -->
                            <div class="col-md-12">
                                <label for="vehicle_id" class="form-label">
                                    Phương tiện <span class="text-danger">*</span>
                                </label>
                                <select name="vehicle_id" id="vehicle_id"
                                        data-error="error-vehicle_id"
                                        class="form-select" required>
                                    <option value="">-- Chọn phương tiện --</option>
                                </select>
                                <p id="error-vehicle_id" class="text-danger small hidden"></p>
                            </div>

                            <!-- Công việc -->
                            <div class="col-md-6">
                                <label for="title" class="form-label">
                                    Công việc <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="title" id="title"
                                    data-error="error-title"
                                    class="form-control" required>
                                <p id="error-title" class="text-danger small hidden"></p>
                            </div>

                            <!-- Số km -->
                            <div class="col-md-6">
                                <label for="odometer" class="form-label">
                                    Số km phương tiện <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="odometer" id="odometer"
                                    min="0" data-error="error-odometer"
                                    class="form-control" required>
                                <p id="error-odometer" class="text-danger small hidden"></p>
                            </div>

                            <!-- Mô tả -->
                            <div class="col-md-12">
                                <label for="description" class="form-label">
                                    Mô tả công việc <span class="text-danger">*</span>
                                </label>
                                <textarea name="description" id="description"
                                        rows="2" data-error="error-description"
                                        class="form-control" required></textarea>
                                <p id="error-description" class="text-danger small hidden"></p>
                            </div>

                            <!-- Ngày bảo dưỡng -->
                            <div class="col-md-6">
                                <label for="scheduled_date" class="form-label">
                                    Ngày bảo dưỡng <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="scheduled_date" id="scheduled_date"
                                    data-error="error-scheduled_date"
                                    class="form-control" required>
                                <p id="error-scheduled_date" class="text-danger small hidden"></p>
                            </div>

                            <!-- Ngày hoàn thành -->
                            <div class="col-md-6">
                                <label for="completed_date" class="form-label">
                                    Ngày hoàn thành
                                </label>
                                <input type="date" name="completed_date" id="completed_date"
                                    data-error="error-completed_date"
                                    class="form-control">
                                <p id="error-completed_date" class="text-danger small hidden"></p>
                            </div>

                            <!-- Chi phí dự kiến -->
                            <div class="col-md-6">
                                <label for="estimated_cost" class="form-label">
                                    Chi phí dự kiến (VNĐ)
                                </label>
                                <input type="number" name="estimated_cost" id="estimated_cost"
                                    min="0" data-error="error-estimated_cost"
                                    class="form-control">
                                <p id="error-estimated_cost" class="text-danger small hidden"></p>
                            </div>

                            <!-- Chi phí thực tế -->
                            <div class="col-md-6">
                                <label for="actual_cost" class="form-label">
                                    Chi phí thực tế (VNĐ)
                                </label>
                                <input type="number" name="actual_cost" id="actual_cost"
                                    min="0" data-error="error-actual_cost"
                                    class="form-control">
                                <p id="error-actual_cost" class="text-danger small hidden"></p>
                            </div>

                            <!-- Ghi chú -->
                            <div class="col-md-12">
                                <label for="notes" class="form-label">
                                    Ghi chú
                                </label>
                                <textarea name="notes" id="notes"
                                        rows="2" data-error="error-notes"
                                        class="form-control"></textarea>
                                <p id="error-notes" class="text-danger small hidden"></p>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>

                        <button type="button" id="createButton"
                                class="btn btn-success">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tạo
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="editUserModal" tabindex="-1"
        aria-labelledby="editUserModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">
                        Chỉnh sửa lịch bảo dưỡng
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <form id="editUserForm">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="leave_type_id" id="editUserId">

                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- Khách hàng: Chỉ Admin -->
                            <div class="col-md-12" id="editCustomerField" style="display: none;">
                                <label class="form-label">
                                    Khách hàng
                                </label>

                                <input type="text" id="edit_customer_name"
                                    class="form-control" readonly>
                            </div>

                            <!-- Phương tiện -->
                            <div class="col-md-12">
                                <label for="edit_vehicle_id" class="form-label">
                                    Phương tiện <span class="text-danger">*</span>
                                </label>

                                <select name="edit_vehicle_id" id="edit_vehicle_id"
                                        data-error="error-edit_vehicle_id"
                                        class="form-select" required>
                                    <option value="">-- Chọn phương tiện --</option>
                                </select>

                                <p id="error-edit_vehicle_id"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Công việc -->
                            <div class="col-md-6">
                                <label for="edit_title" class="form-label">
                                    Công việc <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name" id="edit_title"
                                    data-error="error-edit-name"
                                    class="form-control" required>

                                <p id="error-edit-name"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Số km -->
                            <div class="col-md-6">
                                <label for="edit_odometer" class="form-label">
                                    Số km phương tiện <span class="text-danger">*</span>
                                </label>

                                <input type="number" name="edit_odometer"
                                    id="edit_odometer" min="0"
                                    data-error="error-edit_odometer"
                                    class="form-control" required>

                                <p id="error-edit_odometer"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Mô tả -->
                            <div class="col-md-12">
                                <label for="edit_description" class="form-label">
                                    Mô tả công việc <span class="text-danger">*</span>
                                </label>

                                <textarea name="edit_description"
                                        id="edit_description" rows="2"
                                        data-error="error-edit_description"
                                        class="form-control" required></textarea>

                                <p id="error-edit_description"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Ngày bảo dưỡng -->
                            <div class="col-md-6">
                                <label for="edit_scheduled_date" class="form-label">
                                    Ngày bảo dưỡng <span class="text-danger">*</span>
                                </label>

                                <input type="date" name="edit_scheduled_date"
                                    id="edit_scheduled_date"
                                    data-error="error-edit_scheduled_date"
                                    class="form-control" required>

                                <p id="error-edit_scheduled_date"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Ngày hoàn thành -->
                            <div class="col-md-6">
                                <label for="edit_completed_date" class="form-label">
                                    Ngày hoàn thành
                                </label>

                                <input type="date" name="edit_completed_date"
                                    id="edit_completed_date"
                                    data-error="error-edit_completed_date"
                                    class="form-control">

                                <p id="error-edit_completed_date"
                                class="text-danger small hidden"></p>
                            </div>
                            
                            <!-- Trạng thái -->
                            <div class="col-md-6" id="editStatusField" style="display: none;">
                                <label for="edit_status" class="form-label">
                                    Trạng thái <span class="text-danger">*</span>
                                </label>

                                <select name="status" id="edit_status"
                                    data-error="error-edit_status"
                                    class="form-select">
                                    <option value="pending">Chưa thực hiện</option>
                                    <option value="in_progress">Đang thực hiện</option>
                                    <option value="completed">Đã hoàn thành</option>
                                    <option value="cancelled">Đã hủy</option>
                                </select>

                                <p id="error-edit_status"
                                    class="text-danger small hidden"></p>
                            </div>

                            <!-- Chi phí dự kiến -->
                            <div class="col-md-6">
                                <label for="edit_estimated_cost" class="form-label">
                                    Chi phí dự kiến (VNĐ)
                                </label>

                                <input type="number" name="edit_estimated_cost"
                                    id="edit_estimated_cost" min="0"
                                    data-error="error-edit_estimated_cost"
                                    class="form-control">

                                <p id="error-edit_estimated_cost"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Chi phí thực tế -->
                            <div class="col-md-6">
                                <label for="edit_actual_cost" class="form-label">
                                    Chi phí thực tế (VNĐ)
                                </label>

                                <input type="number" name="edit_actual_cost"
                                    id="edit_actual_cost" min="0"
                                    data-error="error-edit_actual_cost"
                                    class="form-control">

                                <p id="error-edit_actual_cost"
                                class="text-danger small hidden"></p>
                            </div>

                            <!-- Ghi chú -->
                            <div class="col-md-12">
                                <label for="edit_notes" class="form-label">
                                    Ghi chú
                                </label>

                                <textarea name="edit_notes" id="edit_notes"
                                        rows="2"
                                        data-error="error-edit_notes"
                                        class="form-control"></textarea>

                                <p id="error-edit_notes"
                                class="text-danger small hidden"></p>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>

                        <button type="button" id="submitEditBtn"
                                class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Lưu
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailUserModal" tabindex="-1"
        aria-labelledby="detailUserModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="detailUserModalLabel">
                        <i class="bi bi-info-circle me-2"></i>
                        Chi tiết lịch bảo dưỡng
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6" id="detail_customer_wrapper" style="display: none;">
                            <label class="form-label fw-bold">Khách hàng</label>
                            <p id="detail_customer"
                            class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phương tiện</label>
                            <p id="detail_vehicle" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Công việc</label>
                            <p id="detail_title" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Mô tả công việc</label>
                            <p id="detail_description" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ngày bảo dưỡng</label>
                            <p id="detail_scheduled_date" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ngày hoàn thành</label>
                            <p id="detail_completed_date" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số KM phương tiện</label>
                            <p id="detail_odometer" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái</label>
                            <p id="detail_status" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Chi phí dự kiến</label>
                            <p id="detail_estimated_cost" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Chi phí thực tế</label>
                            <p id="detail_actual_cost" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Ghi chú</label>
                            <p id="detail_notes" class="form-control-plaintext border rounded p-2 mb-0">-</p>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">
                        Đóng
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- Bảng danh sách người dùng --}}
    <div class="mx-auto mt-8 bg-white shadow rounded-xl">
        <table class="min-w-full bg-white border border-gray-300 rounded-lg">
            <thead id="maintenanceTableHead"></thead>
            
            <tbody id="leaveTypeTable"></tbody>
        </table>

        {{-- Phân trang --}}
        <div class="flex justify-center mt-6">
            <div id="pagination" class="flex items-center gap-1 bg-gray-100 px-4 py-2 rounded-lg shadow-sm"></div>
        </div>
    </div>
@endsection
@section('script')
<script>
    const token = localStorage.getItem('token');
    const currentUser = JSON.parse(localStorage.getItem("user"));
    const userRole = currentUser?.role;
    let currentKeyword = '';
    let debounceTimeout;
    const customerSelect = document.getElementById('customer_id');
    const vehicleSelect = document.getElementById('vehicle_id');
    const statusField = document.getElementById('editStatusField');
    const statusSelect = document.getElementById('edit_status');

    const customerFilterWrapper =
                document.getElementById('customerFilterWrapper');

    const customerFilter =
                document.getElementById('customerFilter');

    async function loadVehicles(customerId = null, selectedId = null) {

        try {
            let url = "/api/vehicles";
            if (userRole === 'admin') {
                url += `?user_id=${encodeURIComponent(customerId)}`;
            }
            const res = await fetch(url, {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('vehicle_id');
            
            const selectEdit = document.getElementById("edit_vehicle_id");

            // reset
            selectAdd.innerHTML = `<option value="">-- Chọn phương tiện --</option>`;
            selectEdit.innerHTML = `<option value="">-- Chọn phương tiện --</option>`;

            departments.forEach(dep => {
                const optionAdd = document.createElement("option");
                optionAdd.value = dep.id;
                optionAdd.textContent = dep.name;
                
                const optionEdit = document.createElement("option");
                optionEdit.value = dep.id;
                optionEdit.textContent = dep.name;
                
                if (selectedId && selectedId == dep.id) {
                    optionEdit.selected = true;
                }
                selectAdd.appendChild(optionAdd);
                selectEdit.appendChild(optionEdit);
            });
            
        } catch (err) {
            console.error("Load vehicle error:", err);
        }
    }

    async function loadCustomers(selectedId = null) {

        try {
            const res = await fetch("/api/users?role=guest", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('customer_id');
            
            const selectEdit = document.getElementById("edit_customer_id");

            // reset
            selectAdd.innerHTML = `<option value="">-- Chọn khách hàng --</option>`;

            departments.forEach(dep => {
                const optionAdd = document.createElement("option");
                optionAdd.value = dep.id;
                optionAdd.textContent = dep.name;                             
                selectAdd.appendChild(optionAdd);

                const optionFilter = document.createElement("option");
                optionFilter.value = dep.id;
                optionFilter.textContent = dep.name;                             
                customerFilter.appendChild(optionFilter);
            });
            
        } catch (err) {
            console.error("Load customer error:", err);
        }
    }

    async function fetchObjects(page = 1, keyword = '') {
        try {
            const res = await fetch(`/api/maintenance-schedules?keyword=${keyword}&page=${page}&user_id=${customerFilter.value}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            
            if (res.status === 401) {
                window.location.href = "/login";
                return;
            }

            const data = await res.json();

            renderObjects(data.data);
            
            renderPagination(data);
        } catch (err) {
            console.error(err);
        }
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination');
        container.innerHTML = '';

        // Prev
        if (meta.current_page > 1) {
            container.innerHTML += `
                <button onclick="fetchObjects(${meta.current_page - 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button onclick="fetchObjects(${i}, currentKeyword)"
                    class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button onclick="fetchObjects(${meta.current_page + 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Next
                </button>
            `;
        }
    }

    function renderObjects(objects) {
        const table = document.getElementById('leaveTypeTable');

        table.innerHTML = '';

        objects.forEach((object, index) => {
            table.innerHTML += `
                <tr>
                    <td class="px-6 py-4">
                        ${index + 1}
                    </td>
                    
                    ${userRole === 'admin' ? `
                        <td class="px-6 py-4">
                            ${object.vehicle?.user?.name ?? '-'}
                        </td>
                    ` : ''}
                    
                    <td class="px-6 py-4">
                        ${object.vehicle.name ?? ''}
                    </td>

                    <td class="px-6 py-4">
                        ${object.title ?? ''}
                    </td>

                    <td class="px-6 py-4">${object.scheduled_date ?? '-'}</td>

                    <td class="px-6 py-4">
                        ${
                            {
                                pending: `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Chưa thực hiện
                                        </span>`,

                                in_progress: `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                Đang thực hiện
                                            </span>`,

                                completed: `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Đã hoàn thành
                                            </span>`,

                                cancelled: `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Đã hủy
                                            </span>`
                            }[object.status] ?? `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                    Không xác định
                                                </span>`
                        }
                    </td>

                    <td class="px-6 py-4 text-center">
                        <button
                            class="btn-detail bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg"
                            data-user='${JSON.stringify(object)}'>
                            <i class="bi bi-eye me-1"></i> Chi tiết
                        </button>
                        ${
                            userRole === 'admin' || object.status === 'pending'
                                ? `
                                    <button
                                        class="btn-edit bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg"
                                        data-user='${JSON.stringify(object)}'>
                                        Sửa
                                    </button>
                                `
                                : ''
                        }

                        ${
                            object.status === 'pending'
                                ? `
                                    <button
                                        class="btn-delete bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
                                        data-id="${object.id}"
                                        data-name="${object.title}">
                                        Xóa
                                    </button>
                                `
                                : ''
                        }
                    </td>
                </tr>
            `;
        });

        attachEvents();
    }

    function attachEvents() {
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', async function () {
                
                const object = JSON.parse(this.dataset.user);

                const isAdmin = userRole === 'admin';

                // Hiển thị thông tin khách hàng nếu là Admin
                const customerField = document.getElementById('editCustomerField');

                if (isAdmin) {
                    customerField.style.display = 'block';

                    document.getElementById('edit_customer_name').value =
                        object.vehicle?.user?.name ?? '-';

                    // Load phương tiện
                    const vehicleSelect = document.getElementById('edit_vehicle_id');

                    vehicleSelect.innerHTML = `
                        <option value="${object.vehicle_id}">
                            ${object.vehicle?.name ?? 'Phương tiện'}
                        </option>
                    `;

                    vehicleSelect.value = object.vehicle_id;

                    // Admin không được thay đổi phương tiện
                    vehicleSelect.disabled = isAdmin;
                    statusField.style.display = 'block';

                    statusSelect.disabled = false;
                    statusSelect.required = true;
                    statusSelect.value = object.status ?? 'pending';

                } else {
                    loadVehicles(null, object.vehicle_id);
                    customerField.style.display = 'none';
                    statusField.style.display = 'none';
                    statusSelect.disabled = true;
                    statusSelect.required = false;
                }

                document.getElementById('editUserId').value = object.id;
                document.getElementById('edit_title').value = object.title ?? '';
                document.getElementById('edit_description').value = object.description ?? '';
                document.getElementById('edit_scheduled_date').value = object.scheduled_date ?? '';
                document.getElementById('edit_completed_date').value = object.completed_date ?? '';
                document.getElementById('edit_odometer').value = object.odometer ?? '';
                document.getElementById('edit_estimated_cost').value = object.estimated_cost ?? '';
                document.getElementById('edit_actual_cost').value = object.actual_cost ?? '';
                document.getElementById('edit_notes').value = object.notes ?? '';
                document.getElementById('edit_status').value = object.status ?? 'pending';

                const modal = new bootstrap.Modal(
                    document.getElementById('editUserModal')
                );
                modal.show();
            });
        });

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', async function () {
                const departmentId = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                Swal.fire({
                    title: `Bạn có chắc muốn xóa phương tiện "${name}" không?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Có",
                    cancelButtonText: "Hủy"
                }).then(async (result) => { // ✅ thêm async ở đây
                    if (result.isConfirmed) {
                        try {
                            const res = await fetch(`/api/maintenance-schedules/${departmentId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                }
                            });

                            // ❗ 204 thì KHÔNG có body
                            if (res.status === 204) {
                                Swal.fire({
                                    title: "Xóa thành công!",
                                    icon: "success"
                                });

                                fetchObjects(1, currentKeyword);
                                return;
                            }

                            const data = await res.json();

                            if (!res.ok) {
                                throw new Error(data.message || 'Lỗi server');
                            }

                        } catch (err) {
                            console.error(err);
                            Swal.fire({
                                title: err.message || "Đã có lỗi xảy ra!",
                                icon: "error"
                            });
                        }
                    }
                });
            });
        });
    }

    function validateForm(formElement) {
        let isValid = true;

        // Lấy tất cả input/select/textarea có required
        const fields = formElement.querySelectorAll('[required]');

        fields.forEach(field => {
            const errorId = field.getAttribute('data-error');
            const errorBox = errorId ? document.getElementById(errorId) : null;

            if (errorBox) {
                errorBox.classList.add('hidden');
                errorBox.innerText = "";
            }

            if (field.value.trim() === "") {
                if (errorBox) {
                    errorBox.innerText = "Vui lòng nhập trường này.";
                    errorBox.classList.remove('hidden');
                }
                isValid = false;
            }
        });

        return isValid;
    }

    document.addEventListener('DOMContentLoaded', async () => {
        fetchObjects();
        loadVehicles();
        loadCustomers();

        if (userRole === 'admin') {

            customerFilterWrapper.classList.remove('hidden');
        }
        
        document.getElementById('maintenanceTableHead').innerHTML = `
            <tr>
                <th class="px-6 py-4">STT</th>

                ${userRole === 'admin' ? `
                    <th class="px-6 py-4">Khách hàng</th>
                ` : ''}

                <th class="px-6 py-4">Phương tiện</th>
                <th class="px-6 py-4">Công việc</th>
                <th class="px-6 py-4">Ngày bảo dưỡng</th>
                <th class="px-6 py-4">Trạng thái</th>
                <th class="px-6 py-4 text-center">Thao tác</th>
            </tr>
        `;

        // Submit Ajax
        document.getElementById('createButton').addEventListener('click', async function () {
            const form = document.getElementById('createUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }

            const button = this;
            button.disabled = true; // Disable nút khi click
            button.innerText = 'Đang lưu...';
            const vehicle_id = document.getElementById('vehicle_id').value;
            const title = document.getElementById('title').value;
            const description = document.getElementById('description').value.trim();
            const scheduled_date = document.getElementById('scheduled_date').value;
            const completed_date = document.getElementById('completed_date').value;
            const odometer = document.getElementById('odometer').value;
            const estimated_cost = document.getElementById('estimated_cost').value;
            const actual_cost = document.getElementById('actual_cost').value;
            const notes = document.getElementById('notes').value;

            try {
                const res = await fetch(`/api/maintenance-schedules`, {
                    method: 'POST', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        vehicle_id: vehicle_id,
                        title: title,
                        description: description,
                        scheduled_date: scheduled_date,
                        completed_date: completed_date,
                        odometer: odometer,
                        estimated_cost: estimated_cost,
                        actual_cost: actual_cost,
                        notes: notes,
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 201) {
                    Swal.fire({
                        title: "Tạo thành công!",
                        icon: "success"
                    });

                    fetchObjects(1, currentKeyword);
                    
                    const modalEl = document.getElementById('createUserModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) {
                        modal.hide();
                    }
                    document.getElementById('createUserForm').reset();    
                    button.disabled = false;
                    button.innerText = 'Tạo';
                    
                } else {
                    throw new Error(data.message || 'Lỗi server');
                }

            } catch (err) {
                console.error(err);

                Swal.fire({
                    title: err.message || "Đã có lỗi xảy ra!",
                    icon: "error"
                });

                button.disabled = false;
                button.innerText = 'Tạo';
            }

        });

        document.getElementById('createUserModal')
            .addEventListener('show.bs.modal', async function () {

                if (userRole === 'admin') {
                    customerField.style.display = 'block';

                    customerSelect.value = '';

                    await loadCustomers();

                    vehicleSelect.innerHTML =
                        '<option value="">-- Chọn khách hàng trước --</option>';

                } else {
                    customerField.style.display = 'none';

                    await loadVehicles();
                }
            });

        // Khi Admin chọn khách hàng
        document.getElementById('customer_id').addEventListener('change', function () {
            const customerId = this.value;

            loadVehicles(customerId);
        });

        // Gửi request cập nhật khi submit
        document.getElementById('submitEditBtn').addEventListener('click', async function () {
            const form = document.getElementById('editUserForm');

            if (!validateForm(form)) return;

            const submitBtn = this;
            submitBtn.disabled = true;
            submitBtn.innerText = 'Đang lưu...';

            const departmentId = document.getElementById('editUserId').value;

            // 🔥 Lấy data từ form
            const vehicle_id = document.getElementById('edit_vehicle_id').value;
            const title = document.getElementById('edit_title').value;
            const description = document.getElementById('edit_description').value.trim();
            const scheduled_date = document.getElementById('edit_scheduled_date').value;
            const completed_date = document.getElementById('edit_completed_date').value;
            const odometer = document.getElementById('edit_odometer').value;
            const estimated_cost = document.getElementById('edit_estimated_cost').value;
            const actual_cost = document.getElementById('edit_actual_cost').value;
            const notes = document.getElementById('edit_notes').value;
            const status = document.getElementById('edit_status').value;

            try {
                const res = await fetch(`/api/maintenance-schedules/${departmentId}`, {
                    method: 'PUT', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        vehicle_id: vehicle_id,
                        title: title,
                        description: description,
                        scheduled_date: scheduled_date,
                        completed_date: completed_date,
                        odometer: odometer,
                        estimated_cost: estimated_cost,
                        actual_cost: actual_cost,
                        notes: notes,
                        status: status
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 200) {
                    Swal.fire({
                        title: "Cập nhật thành công!",
                        icon: "success"
                    });

                    fetchObjects(1, currentKeyword);
                    
                    const modalEl = document.getElementById('editUserModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) {
                        modal.hide();
                    }
                    document.getElementById('editUserForm').reset();    
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Lưu';
                    
                } else {
                    throw new Error(data.message || 'Lỗi server');
                }

            } catch (err) {
                console.error(err);

                Swal.fire({
                    title: err.message || "Đã có lỗi xảy ra!",
                    icon: "error"
                });

                submitBtn.disabled = false;
                submitBtn.innerText = 'Lưu';
            }
        });


        document.addEventListener('click', function (event) {
            const button = event.target.closest('.btn-detail');

            if (!button) return;

            // Lấy dữ liệu từ button
            const object = JSON.parse(button.dataset.user);

            // Hàm hiển thị dữ liệu
            const setValue = (id, value) => {
                document.getElementById(id).textContent = value ?? '-';
            };

            // Format ngày dd-mm-yyyy
            const formatDate = (date) => {
                if (!date) return '-';

                const [year, month, day] = date.substring(0, 10).split('-');
                return `${day}-${month}-${year}`;
            };

            // Format tiền VNĐ
            const formatCurrency = (value) => {
                if (value === null || value === undefined || value === '') {
                    return '-';
                }

                return Number(value).toLocaleString('vi-VN') + ' VNĐ';
            };

            // Trạng thái
            const statusMap = {
                pending: 'Chưa thực hiện',
                in_progress: 'Đang thực hiện',
                completed: 'Đã hoàn thành',
                cancelled: 'Đã hủy'
            };

            // Đổ dữ liệu vào modal
            const customerWrapper = document.getElementById('detail_customer_wrapper');

            if (userRole === 'admin') {
                customerWrapper.style.display = 'block';

                setValue(
                    'detail_customer',
                    object.vehicle?.user?.name ?? '-'
                );
            } else {
                customerWrapper.style.display = 'none';
            }
            
            setValue('detail_vehicle', object.vehicle?.name);
            setValue('detail_title', object.title);
            setValue('detail_description', object.description);
            setValue('detail_scheduled_date', formatDate(object.scheduled_date));
            setValue('detail_completed_date', formatDate(object.completed_date));

            setValue(
                'detail_odometer',
                object.odometer != null
                    ? Number(object.odometer).toLocaleString('vi-VN') + ' km'
                    : '-'
            );

            setValue('detail_status', statusMap[object.status] ?? object.status);
            setValue('detail_estimated_cost', formatCurrency(object.estimated_cost));
            setValue('detail_actual_cost', formatCurrency(object.actual_cost));
            setValue('detail_notes', object.notes);

            // Mở modal Bootstrap
            const modalElement = document.getElementById('detailUserModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();
        });

        // Search input + debounce
        const searchInput = document.getElementById('searchInput');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimeout);

                debounceTimeout = setTimeout(() => {
                    currentKeyword = this.value;

                    // luôn quay về page 1 khi search
                    fetchObjects(1, currentKeyword);

                }, 300);
            });
        }

        customerFilter.addEventListener('change', function () {
            fetchObjects(1, currentKeyword);
    });

       
    });
</script>
@endsection
