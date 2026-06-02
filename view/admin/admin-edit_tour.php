<?php 
if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); 

// Khai báo mặc định để tránh báo lỗi IDE/editor (Undefined variable)
if (!isset($getone)) {
    $getone = [];
}
if (!isset($id)) {
    $id = '';
}
?>
<form action="index.php?act=admin-edit_tour" method="POST" enctype="multipart/form-data" class="contents">
    <div class="modal-content bg-white w-full max-w-5xl rounded-xl shadow-2xl h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white rounded-t-xl">
            <h3 class="text-xl font-bold text-gray-900">Cập nhật Tour</h3>

        </div>

        <div class="p-6 overflow-y-auto flex-1 bg-gray-50 custom-scrollbar">
            <div class="space-y-6">
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                        <i data-lucide="info" class="w-4 h-4 text-primary"></i> Thông
                        tin cơ bản
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tên Tour <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="ten_tour" value="<?= $getone['ten_tour'] ?> "
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="Ví dụ: Tour Đà Nẵng - Hội An 3N2Đ" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Địa điểm <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="dia_diem" value="<?= $getone['dia_diem'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="Đà Nẵng" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Thời gian <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="thoi_gian" value="<?= $getone['thoi_gian'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="3 ngày 2 đêm" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá (VNĐ) <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="gia" value="<?= $getone['gia_nguoi_lon'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="4999000" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                            <input type="text" name="danh_muc" value="<?= $getone['danh_muc'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="Khám phá, Nghỉ dưỡng..." />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Chọn ảnh mới (nếu muốn thay đổi)
                                <span class="text-red-500">*</span></label>
                            <input type="file" name="anh_dai_dien"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition" />
                            <img src="<?=$getone['anh_dai_dien']?>" width="100px" alt="">
                        </div>

                        <div class="grid grid-cols-3 gap-3 md:col-span-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Đánh giá (0-5)</label>
                                <input type="number" step="0.1" max="5" name="danh_gia"
                                    value="<?= isset($getone['danh_gia']) ? $getone['danh_gia'] : '5.0' ?>"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Số đánh giá</label>
                                <input type="number" name="so_luot_danh_gia" 
                                    value="<?= isset($getone['so_luot_danh_gia']) ? $getone['so_luot_danh_gia'] : '0' ?>"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Max người</label>
                                <input type="number" name="so_nguoi_toi_da" 
                                    value="<?= isset($getone['so_nguoi_toi_da']) ? $getone['so_nguoi_toi_da'] : '20' ?>"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none" />
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                            <textarea rows="3" name="mo_ta_chi_tiet"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition resize-none"
                                placeholder="Mô tả về tour..."><?= $getone['mo_ta_chi_tiet'] ?></textarea>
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
                            <?php if(isset($list_highlights) && count($list_highlights) > 0): ?>
                            <?php foreach($list_highlights as $item): ?>
                            <div class="flex gap-2 group">
                                <input type="text" name="diem_noi_bat[]" value="<?= $item['noi_dung'] ?>"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition"
                                    placeholder="Nhập điểm nổi bật..." />
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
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
                            <?php if(isset($list_gallery) && count($list_gallery) > 0): ?>
                            <div class="grid grid-cols-4 gap-2 mb-2">
                                <?php foreach($list_gallery as $img): ?>
                                <div class="relative group">
                                    <img src="<?= $img['duong_dan_anh'] ?>"
                                        class="w-full h-20 object-cover rounded-md border">
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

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
                        <h4 class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i data-lucide="calendar-days" class="w-4 h-4 text-primary"></i>
                            Lịch trình chi tiết
                        </h4>
                        <button type="button" onclick="addItineraryDay()"
                            class="text-xs bg-accent text-white hover:bg-[#e68a2e] px-3 py-1.5 rounded-md font-medium transition flex items-center gap-1 shadow-sm">
                            <i data-lucide="plus" class="w-3 h-3"></i> Thêm Ngày
                        </button>
                    </div>
                    <div id="itinerary-container" class="space-y-4">
                        <?php 
                            if(isset($list_itinerary) && count($list_itinerary) > 0): 
                                foreach($list_itinerary as $index => $day): 
                                    // Giải mã JSON hoạt động thành mảng PHP
                                    $activities = json_decode($day['danh_sach_hoat_dong'], true);
                                    $dayCount = $index + 1;
                            ?>
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 day-block relative group/day">
                            <div class="flex justify-between items-center mb-3">
                                <h5 class="font-bold text-primary text-sm flex items-center gap-2">
                                    <span
                                        class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs"><?= $dayCount ?></span>
                                    Ngày <?= $dayCount ?>
                                </h5>
                                <button type="button" onclick="this.closest('.day-block').remove()"
                                    class="text-red-500 hover:bg-red-50 p-1.5 rounded text-xs font-medium transition flex items-center gap-1 opacity-0 group-hover/day:opacity-100">
                                    <i data-lucide="trash" class="w-3 h-3"></i> Xóa ngày
                                </button>
                            </div>

                            <input type="text" name="lich_trinh[<?= $index ?>][tieu_de]" value="<?= $day['tieu_de'] ?>"
                                class="w-full px-3 py-2 mb-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                                placeholder="Tiêu đề ngày (VD: TP.HCM - Đà Nẵng)" />

                            <div class="space-y-2 pl-3 border-l-2 border-gray-200 activity-list">
                                <label class="text-xs text-gray-500 font-medium">Hoạt động trong ngày:</label>

                                <?php if(is_array($activities)): foreach($activities as $act): ?>
                                <div class="flex gap-2 mb-2">
                                    <input type="text" name="lich_trinh[<?= $index ?>][hoat_dong][]" value="<?= $act ?>"
                                        class="flex-1 px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:border-primary"
                                        placeholder="Hoạt động..." />
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-gray-400 hover:text-red-500">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                <?php endforeach; endif; ?>
                            </div>

                            <button type="button" onclick="addActivity(this, <?= $index ?>)"
                                class="mt-2 text-xs text-primary hover:text-[#0d3f6b] font-medium flex items-center gap-1 pl-3">
                                <i data-lucide="plus-circle" class="w-3 h-3"></i> Thêm hoạt động
                            </button>
                        </div>
                        <?php endforeach; endif; ?>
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
                            <?php if(isset($list_included)): foreach($list_included as $item): ?>
                            <div class="flex gap-2 group">
                                <input type="text" name="bao_gom[]" value="<?= $item['noi_dung'] ?>"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-green-500 outline-none transition"
                                    placeholder="Dịch vụ bao gồm..." />
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-gray-400 hover:text-red-500 p-2">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-4 border-b pb-2">
                            <h4 class="font-bold text-red-700 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <i data-lucide="x-circle" class="w-4 h-4"></i> Không bao gồm
                            </h4>
                            <button type="button" onclick="addItem('excluded-container', 'Dịch vụ không bao gồm...')"
                                class="text-xs bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-md font-medium transition">
                                <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                            </button>
                        </div>
                        <div id="excluded-container" class="space-y-2.5">
                            <?php if(isset($list_excluded)): foreach($list_excluded as $item): ?>
                            <div class="flex gap-2 group">
                                <input type="text" name="khong_bao_gom[]" value="<?= $item['noi_dung'] ?>"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-red-500 outline-none transition"
                                    placeholder="Dịch vụ không bao gồm..." />
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-gray-400 hover:text-red-500 p-2">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <?php endforeach; endif; ?>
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
                            <input type="text" name="diem_khoi_hanh" value="<?= $getone['diem_khoi_hanh'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                placeholder="Ví dụ: Hà Nội" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Điểm kết thúc</label>
                            <input type="text" name="diem_ket_thuc" value="<?= $getone['diem_ket_thuc'] ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                placeholder="Ví dụ: Hà Nội" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Độ tuổi tối thiểu</label>
                            <input type="number" name="do_tuoi_toi_thieu" 
                                value="<?= isset($getone['do_tuoi_toi_thieu']) ? $getone['do_tuoi_toi_thieu'] : '0' ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Chính sách hủy tour</label>
                            <textarea rows="2" name="chinh_sach_huy"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none resize-none"><?= $getone['chinh_sach_huy'] ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end gap-3 rounded-b-xl sticky bottom-0 z-10">
            <a href="index.php?act=admin-tours"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                Quay lại
            </a>
            <input type="hidden" name="anh_dai_dien_cu" value="<?= $getone['anh_dai_dien'] ?>">
            <input type="hidden" name="id" value="<?= $id?>">
            <button type="submit" name="edit_tour" value="1"
                class="px-6 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-[#0d3f6b] shadow-md transition transform active:scale-95">
                Cập Nhật
            </button>
        </div>
    </div>
</form>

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