@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Danh sách phương tiện</h2>

    {{-- Nút Tạo người dùng mới --}}
    <div class="mb-6 text-right">
        <button type="button"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow inline-block"
                data-bs-toggle="modal" data-bs-target="#createUserModal">
            + Tạo mới
        </button>
    </div>

    {{-- Search and Filter --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-4 w-full">
            <input
                type="text"
                placeholder="Tìm kiếm..."
                class="px-4 py-2 border border-gray-300 rounded-lg w-1/3"
                id="searchInput"
                value="{{ request('keyword') }}"
            />
        </div>
    </div>

    {{-- Modal Tạo người dùng --}}
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Tạo mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="createUserForm">
                @csrf

                <div class="modal-body">
                    <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Loại phương tiện</label>
                            <select name="vehicle_type_id" id="vehicle_type_id" data-error="error-vehicle_type_id"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg">
                                <option value="">-- Chọn loại phương tiện --</option>
                            </select>
                            <p id="error-vehicle_type_id" class="text-red-600 text-sm hidden"></p>
                        </div>

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-semibold text-gray-700">
                            Tên phương tiện <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               data-error="error-name"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-name" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="license_plate" class="block text-sm font-semibold text-gray-700">
                            Biển số xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="license_plate"
                               id="license_plate"
                               data-error="error-license_plate"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-license_plate" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="brand" class="block text-sm font-semibold text-gray-700">
                        Hãng xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="brand"
                               id="brand"
                               data-error="error-brand"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-brand" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="model" class="block text-sm font-semibold text-gray-700">
                        Dòng xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="model"
                               id="model"
                               data-error="error-model"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-model" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="manufacture_year" class="block text-sm font-semibold text-gray-700">
                        Năm sản xuất <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                               name="manufacture_year"
                               id="manufacture_year"
                               data-error="error-manufacture_year"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-manufacture_year" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="model" class="block text-sm font-semibold text-gray-700">
                        Màu xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="color"
                               id="color"
                               data-error="error-color"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-color" class="text-red-600 text-sm hidden"></p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg shadow"
                            data-bs-dismiss="modal">
                        Hủy
                    </button>

                    <button type="button"
                            id="createButton"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow">
                        Tạo
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editUserForm">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="leave_type_id" id="editUserId">

                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Loại phương tiện</label>
                            <select name="edit_vehicle_type_id" id="edit_vehicle_type_id" data-error="error-edit_vehicle_type_id"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg">
                                <option value="">-- Chọn loại phương tiện --</option>
                            </select>
                            <p id="error-edit_vehicle_type_id" class="text-red-600 text-sm hidden"></p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="editName" class="block text-sm font-semibold text-gray-700">
                                Tên phương tiện <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                name="name"
                                id="editName"
                                data-error="error-edit-name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                required>

                            <p id="error-edit-name"
                            class="text-red-600 text-sm hidden"></p>
                        </div>
                        
                        <div class="mb-4">
                        <label for="edit_license_plate" class="block text-sm font-semibold text-gray-700">
                            Biển số xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="edit_license_plate"
                               id="edit_license_plate"
                               data-error="error-edit_license_plate"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-edit_license_plate" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit_brand" class="block text-sm font-semibold text-gray-700">
                        Hãng xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="edit_brand"
                               id="edit_brand"
                               data-error="error-edit_brand"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-edit_brand" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit_model" class="block text-sm font-semibold text-gray-700">
                        Dòng xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="edit_model"
                               id="edit_model"
                               data-error="error-edit_model"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-edit_model" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit_manufacture_year" class="block text-sm font-semibold text-gray-700">
                        Năm sản xuất <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                               name="edit_manufacture_year"
                               id="edit_manufacture_year"
                               data-error="error-edit_manufacture_year"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-edit_manufacture_year" class="text-red-600 text-sm hidden"></p>
                    </div>

                    <div class="mb-4">
                        <label for="edit_color" class="block text-sm font-semibold text-gray-700">
                        Màu xe <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="edit_color"
                               id="edit_color"
                               data-error="error-edit_color"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                               required>

                        <p id="error-edit_color" class="text-red-600 text-sm hidden"></p>
                    </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg shadow"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>

                        <button type="button"
                                id="submitEditBtn"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">
                            Lưu
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Bảng danh sách người dùng --}}
    <div class="mx-auto mt-8 bg-white shadow rounded-xl">
        <table class="min-w-full bg-white border border-gray-300 rounded-lg">
            <thead>
                <tr>
                    <th class="px-6 py-4">STT</th>
                    <th class="px-6 py-4">Loại phương tiện</th>
                    <th class="px-6 py-4">Tên phương tiện</th>
                    <th class="px-6 py-4">Biển số xe</th>
                    <th class="px-6 py-4">Hãng xe</th>
                    <th class="px-6 py-4">Dòng xe</th>
                    <th class="px-6 py-4">Năm sản xuất</th>
                    <th class="px-6 py-4">Màu xe</th>
                    <th class="px-6 py-4 text-center">Thao tác</th>
                </tr>
            </thead>
            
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

    let currentKeyword = '';
    let debounceTimeout;

    async function loadVehicleTypes(selectedId = null) {

        try {
            const res = await fetch("/api/vehicle-types", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('vehicle_type_id');
            
            const selectEdit = document.getElementById("edit_vehicle_type_id");

            // reset
            selectAdd.innerHTML = `<option value="">-- Chọn loại phương tiện --</option>`;
            selectEdit.innerHTML = `<option value="">-- Chọn loại phương tiện --</option>`;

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
            console.error("Load vehicle type error:", err);
        }
    }

    async function fetchLeaveTypes(page = 1, keyword = '') {
        try {
            const res = await fetch(`/api/vehicles?keyword=${keyword}&page=${page}`, {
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

            renderLeaveTypes(data.data);
            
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
                <button onclick="fetchLeaveTypes(${meta.current_page - 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button onclick="fetchLeaveTypes(${i}, currentKeyword)"
                    class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button onclick="fetchLeaveTypes(${meta.current_page + 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Next
                </button>
            `;
        }
    }

    function renderLeaveTypes(leaveTypes) {
        const table = document.getElementById('leaveTypeTable');

        table.innerHTML = '';

        leaveTypes.forEach((leaveType, index) => {
            table.innerHTML += `
                <tr>
                    <td class="px-6 py-4">
                        ${index + 1}
                    </td>

                    <td class="px-6 py-4">
                        ${leaveType.vehicle_type.name ?? ''}
                    </td>

                    <td class="px-6 py-4">
                        ${leaveType.name ?? ''}
                    </td>

                    <td class="px-6 py-4">${leaveType.license_plate ?? '-'}</td>

                    <td class="px-6 py-4">${leaveType.brand ?? '-'}</td>

                    <td class="px-6 py-4">${leaveType.model ?? '-'}</td>

                    <td class="px-6 py-4">${leaveType.manufacture_year ?? '-'}</td>

                    <td class="px-6 py-4">${leaveType.color ?? '-'}</td>

                    <td class="px-6 py-4 text-center">
                        <button
                            class="btn-edit bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg"
                            data-user='${JSON.stringify(leaveType)}'>
                            Sửa
                        </button>

                        <button
                            class="btn-delete bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg ml-2"
                            data-id="${leaveType.id}"
                            data-name="${leaveType.name}">
                            Xóa
                        </button>
                    </td>
                </tr>
            `;
        });

        attachEvents();
    }

    function attachEvents() {
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', async function () {
                
                const leaveType = JSON.parse(this.dataset.user);
                loadVehicleTypes(leaveType.vehicle_type_id);

                document.getElementById('editUserId').value = leaveType.id;
                document.getElementById('editName').value = leaveType.name ?? '';
                document.getElementById('edit_license_plate').value = leaveType.license_plate ?? '';
                document.getElementById('edit_brand').value = leaveType.brand ?? '';
                document.getElementById('edit_model').value = leaveType.model ?? '';
                document.getElementById('edit_manufacture_year').value = leaveType.manufacture_year ?? '';
                document.getElementById('edit_color').value = leaveType.color ?? '';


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
                            const res = await fetch(`/api/vehicles/${departmentId}`, {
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

                                fetchLeaveTypes(1, currentKeyword);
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
        fetchLeaveTypes();
        loadVehicleTypes();

        // Submit Ajax
        document.getElementById('createButton').addEventListener('click', async function () {
            const form = document.getElementById('createUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }

            const button = this;
            button.disabled = true; // Disable nút khi click
            button.innerText = 'Đang lưu...';
            const vehicle_type_id = document.getElementById('vehicle_type_id').value;
            const name = document.getElementById('name').value;
            const license_plate = document.getElementById('license_plate').value.trim();
            const brand = document.getElementById('brand').value.trim();
            const model = document.getElementById('model').value.trim();
            const manufacture_year = document.getElementById('manufacture_year').value.trim();
            const color = document.getElementById('color').value.trim();

            try {
                const res = await fetch(`/api/vehicles`, {
                    method: 'POST', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        vehicle_type_id: vehicle_type_id,
                        name: name,
                        license_plate: license_plate,
                        brand: brand,
                        model: model,
                        manufacture_year: manufacture_year,
                        color: color,
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 201) {
                    Swal.fire({
                        title: "Tạo thành công!",
                        icon: "success"
                    });

                    fetchLeaveTypes(1, currentKeyword);
                    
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

        // Gửi request cập nhật khi submit
        document.getElementById('submitEditBtn').addEventListener('click', async function () {
            const form = document.getElementById('editUserForm');

            if (!validateForm(form)) return;

            const submitBtn = this;
            submitBtn.disabled = true;
            submitBtn.innerText = 'Đang lưu...';

            const departmentId = document.getElementById('editUserId').value;

            // 🔥 Lấy data từ form
            const vehicle_type_id = document.getElementById('edit_vehicle_type_id').value;
            const name = document.getElementById('editName').value;
            const license_plate = document.getElementById('edit_license_plate').value.trim();
            const brand = document.getElementById('edit_brand').value.trim();
            const model = document.getElementById('edit_model').value.trim();
            const manufacture_year = document.getElementById('edit_manufacture_year').value.trim();
            const color = document.getElementById('edit_color').value.trim();

            try {
                const res = await fetch(`/api/vehicles/${departmentId}`, {
                    method: 'PUT', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        vehicle_type_id:vehicle_type_id,
                        name: name,
                        license_plate: license_plate,
                        brand: brand,
                        model: model,
                        manufacture_year: manufacture_year,
                        color: color,
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 200) {
                    Swal.fire({
                        title: "Cập nhật thành công!",
                        icon: "success"
                    });

                    fetchLeaveTypes(1, currentKeyword);
                    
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


        // Search input + debounce
        const searchInput = document.getElementById('searchInput');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimeout);

                debounceTimeout = setTimeout(() => {
                    currentKeyword = this.value;

                    // luôn quay về page 1 khi search
                    fetchLeaveTypes(1, currentKeyword);

                }, 300);
            });
        }

       
    });
</script>
@endsection
