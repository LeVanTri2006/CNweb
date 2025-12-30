<header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Quản lý Đặt chỗ</h2>
</header>
<main class="p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-3xl font-bold text-gray-900 mb-1" id="stat-pending">
                0
            </div>
            <p class="text-sm text-gray-500">Chờ xác nhận</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-3xl font-bold text-gray-900 mb-1" id="stat-confirmed">
                0
            </div>
            <p class="text-sm text-gray-500">Đã xác nhận</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-3xl font-bold text-gray-900 mb-1" id="stat-total">
                0
            </div>
            <p class="text-sm text-gray-500">Tổng số booking</p>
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
                <option value="pending">Chờ xác nhận</option>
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
                    <th class="p-4 text-right font-medium text-gray-500">
                        Hành động
                    </th>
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

<div id="detail-modal" class="modal fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="modal-content bg-white w-full max-w-2xl rounded-xl shadow-2xl relative z-10 overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Chi tiết đặt chỗ</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-6" id="modal-body-content"></div>
        <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-3" id="modal-footer-actions"></div>
    </div>
</div>

<script>
// DATA MẪU
let bookings = [{
        id: "1",
        bookingCode: "#BK001",
        customerName: "Nguyễn Văn A",
        customerEmail: "nguyenvana@example.com",
        customerPhone: "0901234567",
        tourName: "Tour Đà Lạt 3N2Đ",
        date: "15/11/2025",
        quantity: 2,
        total: "9,000,000đ",
        status: "confirmed",
        bookingDate: "10/11/2025",
    },
    {
        id: "2",
        bookingCode: "#BK002",
        customerName: "Trần Thị B",
        customerEmail: "tranthib@example.com",
        customerPhone: "0902345678",
        tourName: "Vé VinWonders Phú Quốc",
        date: "16/11/2025",
        quantity: 4,
        total: "3,400,000đ",
        status: "pending",
        bookingDate: "11/11/2025",
    },
    {
        id: "3",
        bookingCode: "#BK003",
        customerName: "Lê Văn C",
        customerEmail: "levanc@example.com",
        customerPhone: "0903456789",
        tourName: "Tour Hạ Long 2N1Đ",
        date: "17/11/2025",
        quantity: 2,
        total: "6,400,000đ",
        status: "confirmed",
        bookingDate: "09/11/2025",
    },
    {
        id: "4",
        bookingCode: "#BK004",
        customerName: "Phạm Thị D",
        customerEmail: "phamthid@example.com",
        customerPhone: "0904567890",
        tourName: "Vé Asia Park Đà Nẵng",
        date: "18/11/2025",
        quantity: 3,
        total: "1,800,000đ",
        status: "cancelled",
        bookingDate: "08/11/2025",
    },
];

function renderBadge(status) {
    const styles = {
        confirmed: "bg-green-100 text-green-800",
        pending: "bg-yellow-100 text-yellow-800",
        cancelled: "bg-red-100 text-red-800",
    };
    const labels = {
        confirmed: "Đã xác nhận",
        pending: "Chờ xác nhận",
        cancelled: "Đã hủy",
    };
    return `<span class="px-2 py-1 rounded-full text-xs font-medium ${styles[status]}">${labels[status]}</span>`;
}

function renderTable(data) {
    const tbody = document.getElementById("booking-table-body");
    const empty = document.getElementById("empty-state");
    tbody.innerHTML = "";
    if (data.length === 0) {
        empty.classList.remove("hidden");
        return;
    }
    empty.classList.add("hidden");

    data.forEach((b) => {
        const tr = document.createElement("tr");
        tr.className = "hover:bg-gray-50";
        tr.innerHTML = `
                    <td class="p-4 font-medium text-primary">${
                      b.bookingCode
                    }</td>
                    <td class="p-4">
                        <div class="font-medium">${b.customerName}</div>
                        <div class="text-xs text-gray-500">${
                          b.customerPhone
                        }</div>
                    </td>
                    <td class="p-4 text-gray-600 truncate max-w-[200px]">${
                      b.tourName
                    }</td>
                    <td class="p-4 text-gray-600">${b.date}</td>
                    <td class="p-4 font-medium">${b.total}</td>
                    <td class="p-4">${renderBadge(b.status)}</td>
                    <td class="p-4 text-right">
                        <button onclick="openModal('${
                          b.id
                        }')" class="p-2 text-gray-400 hover:text-primary"><i data-lucide="eye" class="w-4 h-4"></i></button>
                    </td>
                `;
        tbody.appendChild(tr);
    });
    lucide.createIcons();
    updateStats();
}

function updateStats() {
    const pending = bookings.filter((b) => b.status === "pending").length;
    document.getElementById("stat-pending").innerText = pending;
    document.getElementById("stat-confirmed").innerText = bookings.filter(
        (b) => b.status === "confirmed"
    ).length;
    document.getElementById("stat-total").innerText = bookings.length;

    const badge = document.getElementById("noti-badge");
    if (pending > 0) badge.classList.remove("hidden");
    else badge.classList.add("hidden");
}

function filterBookings() {
    const term = document
        .getElementById("search-input")
        .value.toLowerCase();
    const status = document.getElementById("status-filter").value;
    const filtered = bookings.filter((b) => {
        const matchTerm =
            b.bookingCode.toLowerCase().includes(term) ||
            b.customerName.toLowerCase().includes(term);
        const matchStatus = status === "all" || b.status === status;
        return matchTerm && matchStatus;
    });
    renderTable(filtered);
}

function openModal(id) {
    const b = bookings.find((item) => item.id === id);
    if (!b) return;

    document.getElementById("modal-body-content").innerHTML = `
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><p class="text-xs text-gray-500 uppercase">Mã đơn</p><p class="font-bold text-primary">${
                      b.bookingCode
                    }</p></div>
                    <div><p class="text-xs text-gray-500 uppercase">Ngày đặt</p><p>${
                      b.bookingDate
                    }</p></div>
                    <div><p class="text-xs text-gray-500 uppercase">Trạng thái</p>${renderBadge(
                      b.status
                    )}</div>
                    <div><p class="text-xs text-gray-500 uppercase">Tổng tiền</p><p class="font-bold text-accent text-lg">${
                      b.total
                    }</p></div>
                </div>
                <div class="border-t pt-4 mb-4">
                    <h4 class="font-bold mb-2">Thông tin khách hàng</h4>
                    <p class="text-sm"><span class="text-gray-500">Họ tên:</span> ${
                      b.customerName
                    }</p>
                    <p class="text-sm"><span class="text-gray-500">Email:</span> ${
                      b.customerEmail
                    }</p>
                    <p class="text-sm"><span class="text-gray-500">SĐT:</span> ${
                      b.customerPhone
                    }</p>
                </div>
                <div class="bg-gray-50 p-3 rounded border">
                    <h4 class="font-bold mb-1 text-sm">Dịch vụ</h4>
                    <p class="text-sm text-gray-700">${b.tourName}</p>
                    <p class="text-xs text-gray-500">Ngày sử dụng: ${
                      b.date
                    } - SL: ${b.quantity} người</p>
                </div>
            `;

    const footer = document.getElementById("modal-footer-actions");
    if (b.status === "pending") {
        footer.innerHTML = `
                    <button onclick="updateStatus('${b.id}', 'cancelled')" class="px-4 py-2 border border-red-200 text-red-600 rounded hover:bg-red-50">Hủy đơn</button>
                    <button onclick="updateStatus('${b.id}', 'confirmed')" class="px-4 py-2 bg-primary text-white rounded hover:bg-[#0d3f6b]">Xác nhận</button>
                `;
    } else {
        footer.innerHTML =
            `<button onclick="closeModal()" class="px-4 py-2 border rounded hover:bg-gray-50">Đóng</button>`;
    }

    document.getElementById("detail-modal").classList.add("active");
}

function closeModal() {
    document.getElementById("detail-modal").classList.remove("active");
}

function updateStatus(id, status) {
    if (confirm("Bạn có chắc chắn muốn thay đổi trạng thái đơn hàng?")) {
        bookings = bookings.map((b) =>
            b.id === id ? {
                ...b,
                status: status
            } : b
        );
        filterBookings();
        closeModal();
    }
}

document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();
    renderTable(bookings);
});
</script>
</body>

</html>