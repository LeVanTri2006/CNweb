<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Quản lý Tours</h2>
    <button onclick="openModal()"
        class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-[#0d3f6b] transition">
        <i data-lucide="plus" class="w-4 h-4"></i> Thêm Tour
    </button>
</header>
<main class="p-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i><input type="text"
                    placeholder="Tìm kiếm tour..." class="w-full pl-10 p-2 border rounded-lg" />
            </div>
            <select class="p-2 border rounded-lg">
                <option>Tất cả điểm đến</option>
                <option>Quảng Ninh</option>
                <option>Đà Lạt</option>
            </select>
            <select class="p-2 border rounded-lg">
                <option>Tất cả loại</option>
                <option>Khám phá</option>
                <option>Nghỉ dưỡng</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="p-4 font-medium text-gray-500">Ảnh</th>
                    <th class="p-4 font-medium text-gray-500">Tên Tour</th>
                    <th class="p-4 font-medium text-gray-500">Điểm đến</th>
                    <th class="p-4 font-medium text-gray-500">Giá</th>
                    <th class="p-4 font-medium text-gray-500">Loại</th>
                    <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                    <th class="p-4 font-medium text-gray-500 text-right">
                        Hành động
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                
                if((isset($getall))&&(count($getall)>0))
                foreach ($getall as $ht) {
                    $trang_thai_text = ($ht['trang_thai'] == 1) ? 'Published' : 'Hidden';
                    $trang_thai_class = ($ht['trang_thai'] == 1) 
                                ? 'bg-green-100 text-green-700' 
                                : 'bg-gray-100 text-gray-700';

                    $link_edit = "index.php?act=admin-edit_tour&id=" . $ht['id'];
                    $link_delete = "index.php?act=admin-del_tour&id=" . $ht['id'];
                    
                    echo '
                    <tr class="hover:bg-gray-50 border-gray-200">
                    <td class="p-4">
                        <img src="'.$ht['anh_dai_dien'].'"
                            class="w-16 h-16 object-cover rounded-lg" />
                    </td>
                    <td class="p-4 font-medium">'.$ht['ten_tour'].'</td>
                    <td class="p-4">'.$ht['dia_diem'].'</td>
                    <td class="p-4 text-primary font-bold">'.number_format($ht['gia_nguoi_lon'],0,',','.').'</td>
                    <td class="p-4">'.$ht['danh_muc'].'</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">'.$trang_thai_text.'</span>
                    </td>
                    <td class="p-4 text-right">
                        <a href="'.$link_edit.'" class="inline-block p-2 text-gray-500 hover:text-primary transition" title="Sửa">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                    </a>
                    <a href="'.$link_delete.'" onclick="return confirm(\'Bạn có chắc chắn muốn xóa tour này không?\')" class="inline-block p-2 text-gray-500 hover:text-red-600 transition" title="Xóa">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </a>
                    </td>
                </tr>
                
                    ';
                } else{
                    echo '<tr><td colspan="7" class="p-4 text-center text-gray-500">Chưa có tour nào trong hệ thống.</td></tr>';
                }
                ?>

            </tbody>
        </table>
    </div>
</main>
</div>
<!-- Modal Thêm Tour -->
<div id="tour-modal" class="modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <form action="index.php?act=admin-tours" method="POST" enctype="multipart/form-data" class="contents">
        <div class="modal-content bg-white w-full max-w-5xl rounded-xl shadow-2xl h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white rounded-t-xl">
                <h3 class="text-xl font-bold text-gray-900">Thêm Tour Mới</h3>
                <button type="button" onclick="closeModal()"
                    class="text-gray-400 hover:text-gray-600 transition p-1 rounded-full hover:bg-gray-100">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 bg-gray-50 custom-scrollbar">
                <div class="space-y-6">
                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <h4
                            class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i data-lucide="info" class="w-4 h-4 text-primary"></i> Thông
                            tin cơ bản
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tên Tour <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="ten_tour"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                    placeholder="Ví dụ: Tour Đà Nẵng - Hội An 3N2Đ" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Địa điểm <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="dia_diem"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                    placeholder="Đà Nẵng" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Thời gian <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="thoi_gian"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                    placeholder="3 ngày 2 đêm" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Giá (VNĐ) <span
                                        class="text-red-500">*</span></label>
                                <input type="number" name="gia"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                    placeholder="4999000" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                                <input type="text" name="danh_muc"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                    placeholder="Khám phá, Nghỉ dưỡng..." />
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh đại diện
                                    <span class="text-red-500">*</span></label>
                                <input type="file" name="anh_dai_dien"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition" />
                            </div>

                            <div class="grid grid-cols-3 gap-3 md:col-span-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Đánh giá (0-5)</label>
                                    <input type="number" step="0.1" max="5" name="danh_gia"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                        value="5.0" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Số đánh giá</label>
                                    <input type="number" name="so_luot_danh_gia"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                        value="0" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Max người</label>
                                    <input type="number" name="so_nguoi_toi_da"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                        value="20" />
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                                <textarea rows="3" name="mo_ta_chi_tiet"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition resize-none"
                                    placeholder="Mô tả về tour..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm h-fit">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h4
                                    class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                                    <i data-lucide="star" class="w-4 h-4 text-accent"></i> Điểm
                                    nổi bật
                                </h4>
                                <button type="button" onclick="addItem('highlights-container', 'Nhập điểm nổi bật...')"
                                    class="text-xs bg-blue-50 text-primary hover:bg-blue-100 px-2.5 py-1.5 rounded-md font-medium transition flex items-center gap-1">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                                </button>
                            </div>
                            <div id="highlights-container" class="space-y-2.5">
                                <div class="flex gap-2 group">
                                    <input type="text" name="diem_noi_bat[]"
                                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition"
                                        placeholder="Nhập điểm nổi bật..." />
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm h-fit">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h4
                                    class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                                    <i data-lucide="image" class="w-4 h-4 text-accent"></i> Thư
                                    viện ảnh
                                </h4>
                                <button type="button" onclick="addItem('gallery-container')"
                                    class="text-xs bg-blue-50 text-primary hover:bg-blue-100 px-2.5 py-1.5 rounded-md font-medium transition flex items-center gap-1">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                                </button>
                            </div>
                            <div id="gallery-container" class="space-y-2.5">
                                <div class="flex gap-2 group">
                                    <input type="file" name="gallery[]"
                                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition" />
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-4 border-b pb-2">
                            <h4
                                class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <i data-lucide="calendar-days" class="w-4 h-4 text-primary"></i>
                                Lịch trình chi tiết
                            </h4>
                            <button type="button" onclick="addItineraryDay()"
                                class="text-xs bg-accent text-white hover:bg-[#e68a2e] px-3 py-1.5 rounded-md font-medium transition flex items-center gap-1 shadow-sm">
                                <i data-lucide="plus" class="w-3 h-3"></i> Thêm Ngày
                            </button>
                        </div>
                        <div id="itinerary-container" class="space-y-4">
                            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 day-block relative group/day">
                                <div class="flex justify-between items-center mb-3">
                                    <h5 class="font-bold text-primary text-sm flex items-center gap-2">
                                        <span
                                            class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                                        Ngày 1
                                    </h5>
                                    <button type="button" onclick="this.closest('.day-block').remove()"
                                        class="text-red-500 hover:bg-red-50 p-1.5 rounded text-xs font-medium transition flex items-center gap-1 opacity-0 group-hover/day:opacity-100">
                                        <i data-lucide="trash" class="w-3 h-3"></i> Xóa ngày
                                    </button>
                                </div>
                                <input type="text" name="lich_trinh[0][tieu_de]"
                                    class="w-full px-3 py-2 mb-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                                    placeholder="Tiêu đề ngày (VD: TP.HCM - Đà Nẵng)" />

                                <div class="space-y-2 pl-3 border-l-2 border-gray-200 activity-list">
                                    <label class="text-xs text-gray-500 font-medium">Hoạt động trong ngày:</label>
                                    <div class="flex gap-2 mb-2">
                                        <input type="text" name="lich_trinh[0][hoat_dong][]"
                                            class="flex-1 px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:border-primary"
                                            placeholder="Hoạt động..." />
                                        <button type="button" onclick="this.parentElement.remove()"
                                            class="text-gray-400 hover:text-red-500">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" onclick="addActivity(this, 0)"
                                    class="mt-2 text-xs text-primary hover:text-[#0d3f6b] font-medium flex items-center gap-1 pl-3">
                                    <i data-lucide="plus-circle" class="w-3 h-3"></i> Thêm hoạt
                                    động
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h4
                                    class="font-bold text-green-700 flex items-center gap-2 text-sm uppercase tracking-wider">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i> Bao gồm
                                </h4>
                                <button type="button" onclick="addItem('included-container', 'Dịch vụ bao gồm...')"
                                    class="text-xs bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-md font-medium transition">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                                </button>
                            </div>
                            <div id="included-container" class="space-y-2.5">
                                <div class="flex gap-2 group">
                                    <input type="text" name="bao_gom[]"
                                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-green-500 outline-none transition"
                                        placeholder="Dịch vụ bao gồm..." />
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-gray-400 hover:text-red-500 p-2">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h4
                                    class="font-bold text-red-700 flex items-center gap-2 text-sm uppercase tracking-wider">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i> Không bao gồm
                                </h4>
                                <button type="button"
                                    onclick="addItem('excluded-container', 'Dịch vụ không bao gồm...')"
                                    class="text-xs bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-md font-medium transition">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                                </button>
                            </div>
                            <div id="excluded-container" class="space-y-2.5">
                                <div class="flex gap-2 group">
                                    <input type="text" name="khong_bao_gom[]"
                                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-red-500 outline-none transition"
                                        placeholder="Dịch vụ không bao gồm..." />
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-gray-400 hover:text-red-500 p-2">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <h4
                            class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider border-b pb-2">
                            <i data-lucide="file-text" class="w-4 h-4 text-primary"></i>
                            Thông tin bổ sung
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Điểm khởi hành</label>
                                <input type="text" name="diem_khoi_hanh"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                    placeholder="Ví dụ: Hà Nội" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Điểm kết thúc</label>
                                <input type="text" name="diem_ket_thuc"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                    placeholder="Ví dụ: Hà Nội" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Độ tuổi tối thiểu</label>
                                <input type="number" name="do_tuoi_toi_thieu"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                    value="0" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Chính sách hủy tour</label>
                                <textarea rows="2" name="chinh_sach_huy"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end gap-3 rounded-b-xl sticky bottom-0 z-10">
                <button type="button" onclick="closeModal()"
                    class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                    Hủy bỏ
                </button>
                <button type="submit" name="them_tour" value="1"
                    class="px-6 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-[#0d3f6b] shadow-md transition transform active:scale-95">
                    Lưu Tour
                </button>
            </div>
        </div>
    </form>
</div>
<script>
lucide.createIcons();
const modal = document.getElementById("tour-modal");

function openModal() {
    modal.classList.add("active");
}

function closeModal() {
    modal.classList.remove("active");
}

// Hàm thêm item chung (Gallery, Highlights, Services)
function addItem(containerId, placeholder) {
    const container = document.getElementById(containerId);
    const div = document.createElement("div");
    div.className = "flex gap-2 group";

    let inputType = "text";
    let inputName = "";
    let ringColor = "primary";

    // Xác định name dựa trên containerId
    if (containerId === 'gallery-container') {
        inputType = "file";
        inputName = 'name="gallery[]"';
    } else if (containerId === 'highlights-container') {
        inputName = 'name="diem_noi_bat[]"';
    } else if (containerId === 'included-container') {
        inputName = 'name="bao_gom[]"';
        ringColor = "green-500";
    } else if (containerId === 'excluded-container') {
        inputName = 'name="khong_bao_gom[]"';
        ringColor = "red-500";
    }

    div.innerHTML = `
            <input type="${inputType}" ${inputName} class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-${ringColor} outline-none transition" placeholder="${placeholder}">
            <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
        `;
    container.appendChild(div);
    lucide.createIcons();
}

// Hàm thêm Ngày lịch trình
function addItineraryDay() {
    const container = document.getElementById("itinerary-container");
    // Đếm số lượng ngày hiện tại để tạo index (0, 1, 2...)
    const dayIndex = container.querySelectorAll('.day-block').length;
    const dayCount = dayIndex + 1; // Số hiển thị (Ngày 1, Ngày 2...)

    const div = document.createElement("div");
    div.className = "border border-gray-200 rounded-lg p-4 bg-gray-50 day-block relative group/day";

    // Lưu ý phần name="..." bên dưới sử dụng biến ${dayIndex}
    div.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h5 class="font-bold text-primary text-sm flex items-center gap-2">
                    <span class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">${dayCount}</span>
                    Ngày ${dayCount}
                </h5>
                <button type="button" onclick="this.closest('.day-block').remove()" class="text-red-500 hover:bg-red-50 p-1.5 rounded text-xs font-medium transition flex items-center gap-1 opacity-0 group-hover/day:opacity-100">
                    <i data-lucide="trash" class="w-3 h-3"></i> Xóa ngày
                </button>
            </div>
            
            <input type="text" name="lich_trinh[${dayIndex}][tieu_de]" class="w-full px-3 py-2 mb-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Tiêu đề ngày (VD: TP.HCM - Đà Nẵng)">
            
            <div class="space-y-2 pl-3 border-l-2 border-gray-200 activity-list">
                <label class="text-xs text-gray-500 font-medium">Hoạt động trong ngày:</label>
                <div class="flex gap-2 mb-2">
                    <input type="text" name="lich_trinh[${dayIndex}][hoat_dong][]" class="flex-1 px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:border-primary" placeholder="Hoạt động...">
                    <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            </div>
            
            <button type="button" onclick="addActivity(this, ${dayIndex})" class="mt-2 text-xs text-primary hover:text-[#0d3f6b] font-medium flex items-center gap-1 pl-3">
                <i data-lucide="plus-circle" class="w-3 h-3"></i> Thêm hoạt động
            </button>
        `;
    container.appendChild(div);
    lucide.createIcons();
}

// Hàm thêm Hoạt động (cần biết thuộc ngày nào)
function addActivity(btn, dayIndex) {
    // Nếu btn được gọi từ HTML tĩnh ban đầu (chưa có dayIndex), mặc định là 0
    if (dayIndex === undefined) dayIndex = 0;

    const list = btn.previousElementSibling;
    const div = document.createElement("div");
    div.className = "flex gap-2 mb-2";

    div.innerHTML = `
            <input type="text" name="lich_trinh[${dayIndex}][hoat_dong][]" class="flex-1 px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:border-primary" placeholder="Hoạt động...">
            <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        `;
    list.appendChild(div);
    lucide.createIcons();
}
</script>
</body>

</html>