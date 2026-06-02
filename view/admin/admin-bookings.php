<?php 
if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); 

$js_data = [];
if(isset($list_bookings) && is_array($list_bookings)){
    foreach($list_bookings as $booking){
        
        $tt_thanh_toan = isset($booking['trang_thai_thanh_toan']) ? intval($booking['trang_thai_thanh_toan']) : 0;
        $tt_don_hang   = isset($booking['trang_thai']) ? intval($booking['trang_thai']) : 0;

        // --- 1. XÁC ĐỊNH TRẠNG THÁI ---
        $status_key = 'unpaid'; 
        if ($tt_don_hang === 2) {
            $status_key = 'cancelled';
        } elseif ($tt_don_hang === 1) {
            $status_key = 'confirmed';
        } elseif ($tt_thanh_toan === 1) {
            $status_key = 'pending';
        } else {
            $status_key = 'unpaid';
        }

        
        $btn_close = '<button onclick="window.closeModal()" style="padding: 8px 16px; border: 1px solid #ccc; border-radius: 4px; background-color: #f3f4f6; color: #374151; font-weight: 600;">Đóng</button>';
        
        
        $btn_cancel = '<button onclick="window.updateStatusDB(\''.$booking['id'].'\', \'cancelled\')" style="padding: 8px 16px; background-color: #dc2626; color: #ffffff; border-radius: 4px; font-weight: 600; border: none; margin-right: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">Hủy đơn</button>';
        
        $btn_confirm = '<button onclick="window.updateStatusDB(\''.$booking['id'].'\', \'confirmed\')" style="padding: 8px 16px; background-color: #2563eb; color: #ffffff; border-radius: 4px; font-weight: 600; border: none; margin-right: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">Xác nhận</button>';

        $buttons_html = '';

        if ($status_key === 'pending') {
            // Đã thanh toán, chờ duyệt -> Hiện Hủy + Xác nhận
            $buttons_html = $btn_cancel . $btn_confirm;
        } elseif ($status_key === 'unpaid') {
            // Chưa thanh toán -> Hiện Hủy + Đóng
            $buttons_html = $btn_cancel . $btn_close;
        } else {
            // Đã xong / Đã hủy -> Chỉ hiện Đóng
            $buttons_html = $btn_close;
        }

        // Format tiền tệ và ngày tháng
        $formatted_total = number_format($booking['tong_tien'] ?? 0, 0, ',', '.') . 'đ';
        $ngay_khoi_hanh = $booking['ngay_khoi_hanh'] ?? date('Y-m-d');
        $date_booked = date('d/m/Y', strtotime($ngay_khoi_hanh));

        $js_data[] = [
            'id' => $booking['id'], 
            'bookingCode' => '#DH' . $booking['id'],
            'customerName' => $booking['ho_ten'] ?? 'Khách lẻ',
            'customerEmail' => $booking['email'] ?? '',
            'customerPhone' => $booking['so_dien_thoai'] ?? '',
            'tourName' => $booking['ten_tour'] ?? 'Tour không xác định',
            'date' => $date_booked,
            'quantity' => ($booking['so_nguoi_lon'] ?? 1) + ($booking['so_tre_em'] ?? 0),
            'total' => $formatted_total,
            'status' => $status_key,
            'paymentStatus' => ($tt_thanh_toan === 1) ? 'Đã thanh toán' : 'Chưa thanh toán',
            'actionButtons' => $buttons_html 
        ];
    }
}
$json_bookings = empty($js_data) ? '[]' : json_encode($js_data, JSON_UNESCAPED_UNICODE);
?>

<div class="flex-1 bg-gray-50 h-full overflow-y-auto">
    <header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Quản lý Đặt chỗ</h2>
    </header>
    <main class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-3xl font-bold text-red-500 mb-1" id="stat-unpaid">0</div>
                <p class="text-sm text-gray-500">Chờ thanh toán</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-3xl font-bold text-yellow-500 mb-1" id="stat-pending">0</div>
                <p class="text-sm text-gray-500">Chờ xác nhận</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-3xl font-bold text-green-600 mb-1" id="stat-confirmed">0</div>
                <p class="text-sm text-gray-500">Đã xác nhận</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-3xl font-bold text-gray-900 mb-1" id="stat-total">0</div>
                <p class="text-sm text-gray-500">Tổng đơn</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                    <input type="text" id="search-input" onkeyup="filterBookings()"
                        placeholder="Tìm kiếm mã đơn, khách hàng..." class="w-full pl-10 p-2 border rounded-lg" />
                </div>
                <select id="status-filter" onchange="filterBookings()" class="p-2 border rounded-lg">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="unpaid">Chờ thanh toán</option>
                    <option value="pending">Chờ xác nhận (Đã TT)</option>
                    <option value="confirmed">Đã xác nhận</option>
                    <option value="cancelled">Đã hủy</option>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="p-4 font-medium text-gray-500">Mã đơn</th>
                        <th class="p-4 font-medium text-gray-500">Khách hàng</th>
                        <th class="p-4 font-medium text-gray-500">Tour/Vé</th>
                        <th class="p-4 font-medium text-gray-500">Ngày đi</th>
                        <th class="p-4 font-medium text-gray-500">Tổng tiền</th>
                        <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                        <th class="p-4 text-right font-medium text-gray-500">Hành động</th>
                    </tr>
                </thead>
                <tbody id="booking-table-body" class="divide-y"></tbody>
            </table>
            <div id="empty-state" class="hidden p-8 text-center text-gray-500">
                Không tìm thấy đơn hàng nào.
            </div>
        </div>
    </main>
</div>

<div id="detail-modal" style="display: none;" class="fixed inset-0 z-[9999] items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="window.closeModal()"></div>
    <div
        class="modal-content bg-white w-full max-w-2xl rounded-xl shadow-2xl relative z-10 overflow-hidden transform transition-all">
        <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Chi tiết đặt chỗ</h3>
            <button onclick="window.closeModal()" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[70vh]" id="modal-body-content"></div>
        <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-3" id="modal-footer-actions"></div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
window.bookings = <?php echo $json_bookings; ?>;

function renderBadge(status) {

    let style = "background-color: #f3f4f6; color: #374151;";
    let label = status;

    if (status === 'confirmed') {
        style = "background-color: #d1fae5; color: #065f46;";
        label = "Đã xác nhận";
    } else if (status === 'pending') {
        style = "background-color: #fef3c7; color: #92400e;";
        label = "Chờ xác nhận";
    } else if (status === 'unpaid') {
        style = "background-color: #fee2e2; color: #b91c1c;";
        label = "Chờ thanh toán";
    } else if (status === 'cancelled') {
        style = "background-color: #e5e7eb; color: #374151;";
        label = "Đã hủy";
    }

    return `<span style="${style} padding: 4px 8px; border-radius: 99px; font-size: 12px; font-weight: 500;">${label}</span>`;
}

function renderTable(data) {
    const tbody = document.getElementById("booking-table-body");
    const empty = document.getElementById("empty-state");
    tbody.innerHTML = "";

    if (!data || data.length === 0) {
        empty.classList.remove("hidden");
        return;
    }
    empty.classList.add("hidden");

    data.forEach((b) => {
        const tr = document.createElement("tr");
        tr.className = "hover:bg-gray-50";
        tr.innerHTML = `
                <td class="p-4 font-medium text-primary">${b.bookingCode}</td>
                <td class="p-4">
                    <div class="font-medium">${b.customerName}</div>
                    <div class="text-xs text-gray-500">${b.customerPhone}</div>
                </td>
                <td class="p-4 text-gray-600 truncate max-w-[200px]">${b.tourName}</td>
                <td class="p-4 text-gray-600">${b.date}</td>
                <td class="p-4 font-medium">${b.total}</td>
                <td class="p-4">${renderBadge(b.status)}</td>
                <td class="p-4 text-right">
                    <button type="button" onclick="window.openModal('${b.id}')" style="cursor: pointer; padding: 4px; color: #6b7280;">
                        <i data-lucide="eye" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                </td>
            `;
        tbody.appendChild(tr);
    });

    if (typeof lucide !== 'undefined') lucide.createIcons();
    updateStats();
}

function updateStats() {
    if (!window.bookings) return;
    document.getElementById("stat-unpaid").innerText = window.bookings.filter(b => b.status === "unpaid").length;
    document.getElementById("stat-pending").innerText = window.bookings.filter(b => b.status === "pending").length;
    document.getElementById("stat-confirmed").innerText = window.bookings.filter(b => b.status === "confirmed").length;
    document.getElementById("stat-total").innerText = window.bookings.length;
}

function filterBookings() {
    const term = document.getElementById("search-input").value.toLowerCase();
    const status = document.getElementById("status-filter").value;
    const filtered = window.bookings.filter((b) => {
        const matchTerm = b.bookingCode.toLowerCase().includes(term) || b.customerName.toLowerCase().includes(
            term);
        const matchStatus = status === "all" || b.status === status;
        return matchTerm && matchStatus;
    });
    renderTable(filtered);
}

window.openModal = function(id) {
    const b = window.bookings.find((item) => item.id == id);

    if (!b) {
        alert("Lỗi: Không tìm thấy dữ liệu đơn hàng ID: " + id);
        return;
    }

    document.getElementById("modal-body-content").innerHTML = `
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div><p class="text-xs text-gray-500 uppercase">Mã đơn</p><p class="font-bold text-primary">${b.bookingCode}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Ngày đi</p><p>${b.date}</p></div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Trạng thái</p>
                    ${renderBadge(b.status)}
                </div>
                <div><p class="text-xs text-gray-500 uppercase">Tổng tiền</p><p class="font-bold text-accent text-lg">${b.total}</p></div>
            </div>
            <div class="border-t pt-4 mb-4">
                <h4 class="font-bold mb-2">Thông tin khách hàng</h4>
                <p class="text-sm"><span class="text-gray-500">Họ tên:</span> ${b.customerName}</p>
                <p class="text-sm"><span class="text-gray-500">Email:</span> ${b.customerEmail}</p>
                <p class="text-sm"><span class="text-gray-500">SĐT:</span> ${b.customerPhone}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded border">
                <h4 class="font-bold mb-1 text-sm">Dịch vụ & Thanh toán</h4>
                <p class="text-sm text-gray-700 font-medium">${b.tourName}</p>
                <p class="text-xs text-gray-500 mt-1">SL khách: ${b.quantity} người</p>
                <p class="text-xs mt-1">
                    Thanh toán: <span class="font-bold ${b.paymentStatus === 'Đã thanh toán' ? 'text-green-600' : 'text-red-500'}">
                    ${b.paymentStatus}
                    </span>
                </p>
            </div>
        `;


    document.getElementById("modal-footer-actions").innerHTML = b.actionButtons;

    const modal = document.getElementById("detail-modal");
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.remove("hidden");
    }
}

window.closeModal = function() {
    const modal = document.getElementById("detail-modal");
    if (modal) {
        modal.style.display = 'none';
        modal.classList.add("hidden");
    }
}

// view/admin/admin-bookings.php

window.updateStatusDB = function(id, status) {
    let msg = "Bạn có chắc chắn muốn cập nhật trạng thái đơn hàng?";
    if (status === 'confirmed') msg = "Xác nhận duyệt đơn hàng này? (Chỉ duyệt khi khách đã thanh toán)";
    if (status === 'cancelled') msg = "Bạn muốn hủy đơn hàng này? Hành động này không thể hoàn tác.";

    if (confirm(msg)) {

        window.location.href = `index.php?act=admin-update-status&id=${id}&status=${status}`;
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("detail-modal");
    if (modal) document.body.appendChild(modal);
    if (typeof lucide !== 'undefined') lucide.createIcons();
    renderTable(window.bookings);
});
</script>