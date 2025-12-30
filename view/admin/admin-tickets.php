<header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Quản lý Vé vui chơi</h2>
    <button onclick="openModal()"
        class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-[#0d3f6b]">
        <i data-lucide="plus" class="w-4 h-4"></i> Thêm Vé
    </button>
</header>
<main class="p-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i><input type="text"
                    placeholder="Tìm kiếm vé..." class="w-full pl-10 p-2 border rounded-lg" />
            </div>
            <select class="p-2 border rounded-lg">
                <option>Tất cả loại</option>
                <option>Công viên</option>
                <option>Bảo tàng</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="p-4 font-medium text-gray-500">Ảnh</th>
                    <th class="p-4 font-medium text-gray-500">Tên Vé</th>
                    <th class="p-4 font-medium text-gray-500">Địa điểm</th>
                    <th class="p-4 font-medium text-gray-500">Giá</th>
                    <th class="p-4 font-medium text-gray-500">Loại</th>
                    <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                    <th class="p-4 text-right font-medium text-gray-500">
                        Hành động
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <tr class="hover:bg-gray-50 border-gray-200">
                    <td class="p-4">
                        <img src="https://images.unsplash.com/photo-1594138804019-d7c0c93b2b5e?w=400"
                            class="w-16 h-16 object-cover rounded-lg" />
                    </td>
                    <td class="p-4 font-medium">VinWonders Phú Quốc</td>
                    <td class="p-4">Kiên Giang</td>
                    <td class="p-4 text-primary font-bold">850,000đ</td>
                    <td class="p-4">Công viên</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Published</span>
                    </td>
                    <td class="p-4 text-right">
                        <button class="p-2 text-gray-500">
                            <i data-lucide="pencil" class="w-4 h-4"></i></button><button
                            class="p-2 text-gray-500 hover:text-red-600">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-4">
                        <img src="https://images.unsplash.com/photo-1486299267070-83823f5448dd?w=400"
                            class="w-16 h-16 object-cover rounded-lg" />
                    </td>
                    <td class="p-4 font-medium">Asia Park Đà Nẵng</td>
                    <td class="p-4">Đà Nẵng</td>
                    <td class="p-4 text-primary font-bold">600,000đ</td>
                    <td class="p-4">Công viên</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Published</span>
                    </td>
                    <td class="p-4 text-right">
                        <button class="p-2 text-gray-500">
                            <i data-lucide="pencil" class="w-4 h-4"></i></button><button
                            class="p-2 text-gray-500 hover:text-red-600">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>
</div>
<!-- Modal Thêm Vé -->
<div id="ticket-modal"
    class="modal fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <div class="modal-content bg-white w-full max-w-4xl rounded-xl shadow-2xl h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white rounded-t-xl">
            <h3 class="text-xl font-bold text-gray-900">Thêm Vé Mới</h3>
            <button onclick="closeModal()"
                class="text-gray-400 hover:text-gray-600 transition p-1 rounded-full hover:bg-gray-100">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1 bg-gray-50 custom-scrollbar">
            <div class="space-y-6">
                <!-- Thông tin cơ bản -->
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                        <i data-lucide="info" class="w-4 h-4 text-primary"></i> Thông
                        tin cơ bản
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tên vé <span
                                    class="text-red-500">*</span></label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="Ví dụ: Vé Sun World Bà Nà Hills" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Địa điểm <span
                                    class="text-red-500">*</span></label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="Đà Nẵng" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Loại vé</label>
                            <select
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition">
                                <option>Công viên giải trí</option>
                                <option>Bảo tàng</option>
                                <option>Khu vui chơi</option>
                                <option>Địa điểm tham quan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá vé người lớn (VNĐ)
                                <span class="text-red-500">*</span></label>
                            <input type="number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="750000" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá vé trẻ em (VNĐ)</label>
                            <input type="number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="525000" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh đại diện (URL)
                                <span class="text-red-500">*</span></label>
                            <input type="url"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                placeholder="https://..." />
                        </div>

                        <div class="grid grid-cols-2 gap-3 md:col-span-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Đánh giá (0-5)</label>
                                <input type="number" step="0.1" max="5"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                    value="4.8" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Số đánh giá</label>
                                <input type="number"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                    value="0" />
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                            <textarea rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition resize-none"
                                placeholder="Mô tả về vé..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Thư viện ảnh -->
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b pb-2">
                        <h4 class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i data-lucide="image" class="w-4 h-4 text-accent"></i> Thư
                            viện ảnh
                        </h4>
                        <button onclick="addImageUrl()"
                            class="text-xs bg-blue-50 text-primary hover:bg-blue-100 px-2.5 py-1.5 rounded-md font-medium transition flex items-center gap-1">
                            <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                        </button>
                    </div>
                    <div id="gallery-container" class="space-y-2.5">
                        <div class="flex gap-2 group">
                            <input type="url"
                                class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition"
                                placeholder="https://..." />
                            <button onclick="this.parentElement.remove()"
                                class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Điểm nổi bật -->
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b pb-2">
                        <h4 class="font-bold text-gray-900 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i data-lucide="star" class="w-4 h-4 text-accent"></i> Điểm
                            nổi bật
                        </h4>
                        <button onclick="addHighlight()"
                            class="text-xs bg-blue-50 text-primary hover:bg-blue-100 px-2.5 py-1.5 rounded-md font-medium transition flex items-center gap-1">
                            <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                        </button>
                    </div>
                    <div id="highlights-container" class="space-y-2.5">
                        <div class="flex gap-2 group">
                            <input type="text"
                                class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition"
                                placeholder="Nhập điểm nổi bật..." />
                            <button onclick="this.parentElement.remove()"
                                class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Vé bao gồm -->
                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-4 border-b pb-2">
                            <h4
                                class="font-bold text-green-700 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <i data-lucide="check-circle" class="w-4 h-4"></i> Vé bao
                                gồm
                            </h4>
                            <button onclick="addIncluded()"
                                class="text-xs bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-md font-medium transition">
                                <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                            </button>
                        </div>
                        <div id="included-container" class="space-y-2.5">
                            <div class="flex gap-2 group">
                                <input type="text"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-green-500 outline-none transition"
                                    placeholder="Dịch vụ bao gồm..." />
                                <button onclick="this.parentElement.remove()"
                                    class="text-gray-400 hover:text-red-500 p-2">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Không bao gồm -->
                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-4 border-b pb-2">
                            <h4 class="font-bold text-red-700 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <i data-lucide="x-circle" class="w-4 h-4"></i> Không bao gồm
                            </h4>
                            <button onclick="addExcluded()"
                                class="text-xs bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-md font-medium transition">
                                <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                            </button>
                        </div>
                        <div id="excluded-container" class="space-y-2.5">
                            <div class="flex gap-2 group">
                                <input type="text"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-red-500 outline-none transition"
                                    placeholder="Dịch vụ không bao gồm..." />
                                <button onclick="this.parentElement.remove()"
                                    class="text-gray-400 hover:text-red-500 p-2">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin bổ sung -->
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <h4
                        class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider border-b pb-2">
                        <i data-lucide="file-text" class="w-4 h-4 text-primary"></i>
                        Thông tin bổ sung
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giờ mở cửa</label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                placeholder="07:00 - 22:00" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Độ tuổi tối thiểu</label>
                            <input type="number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                value="0" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ chi tiết</label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none"
                                placeholder="Hoà Ninh, Hoà Vang, Đà Nẵng" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Chính sách hủy vé</label>
                            <textarea rows="2"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 outline-none resize-none"
                                placeholder="Miễn phí 100% nếu hủy trước 24 giờ..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end gap-3 rounded-b-xl sticky bottom-0 z-10">
            <button onclick="closeModal()"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                Hủy bỏ
            </button>
            <button
                class="px-6 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-[#0d3f6b] shadow-md transition transform active:scale-95">
                Lưu Vé
            </button>
        </div>
    </div>
</div>
<script>
lucide.createIcons();

const modal = document.getElementById("ticket-modal");

function openModal() {
    modal.classList.add("active");
}

function closeModal() {
    modal.classList.remove("active");
}

function addImageUrl() {
    const container = document.getElementById("gallery-container");
    const div = document.createElement("div");
    div.className = "flex gap-2 group";
    div.innerHTML = `
          <input type="url" class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition" placeholder="https://...">
          <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
      `;
    container.appendChild(div);
    lucide.createIcons();
}

function addHighlight() {
    const container = document.getElementById("highlights-container");
    const div = document.createElement("div");
    div.className = "flex gap-2 group";
    div.innerHTML = `
          <input type="text" class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-primary outline-none transition" placeholder="Nhập điểm nổi bật...">
          <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
      `;
    container.appendChild(div);
    lucide.createIcons();
}

function addIncluded() {
    const container = document.getElementById("included-container");
    const div = document.createElement("div");
    div.className = "flex gap-2 group";
    div.innerHTML = `
          <input type="text" class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-green-500 outline-none transition" placeholder="Dịch vụ bao gồm...">
          <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500 p-2"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
      `;
    container.appendChild(div);
    lucide.createIcons();
}

function addExcluded() {
    const container = document.getElementById("excluded-container");
    const div = document.createElement("div");
    div.className = "flex gap-2 group";
    div.innerHTML = `
          <input type="text" class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-red-500 outline-none transition" placeholder="Dịch vụ không bao gồm...">
          <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500 p-2"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
      `;
    container.appendChild(div);
    lucide.createIcons();
}
</script>
</body>

</html>