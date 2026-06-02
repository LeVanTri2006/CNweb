<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<main class="p-6">
    <div class="flex gap-2 mb-6 bg-white p-1 rounded-lg w-fit border border-gray-100">
        <button onclick="switchTab('faq')" id="btn-faq"
            class="px-4 py-2 rounded-md bg-primary text-white text-sm font-medium">
            FAQ
        </button>
    </div>

    <div id="tab-faq" class="content-tab block">
        <div class="flex justify-end mb-4">
            <button onclick="openFaqModal()" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:opacity-90 transition-opacity">
                <i data-lucide="plus" class="w-4 h-4"></i> Thêm FAQ
            </button>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4 text-sm font-medium text-gray-500">Câu hỏi</th>
                        <th class="p-4 text-sm font-medium text-gray-500">Câu trả lời</th>
                        <th class="p-4 text-sm font-medium text-gray-500" style="white-space:nowrap">Trạng thái</th>
                        <th class="p-4 text-right text-sm font-medium text-gray-500">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                <?php if(isset($list_faq) && count($list_faq) > 0): ?>
                <?php foreach($list_faq as $faq): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-medium text-gray-800 max-w-xs">
                            <?php echo htmlspecialchars($faq['cau_hoi']); ?>
                        </td>
                        <td class="p-4 text-gray-600 max-w-sm">
                            <span class="line-clamp-2 block" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?php echo htmlspecialchars($faq['tra_loi']); ?>
                            </span>
                        </td>
                        <td class="p-4" style="white-space:nowrap">
                            <?php if($faq['an_hien'] == 1): ?>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Hiển thị</span>
                            <?php else: ?>
                            <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">Ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="index.php?act=admin-edit-faq&id=<?php echo $faq['id']; ?>"
                                    class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    title="Sửa">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <a href="index.php?act=admin-faq-delete&id=<?php echo $faq['id']; ?>"
                                   onclick="return confirm('Xoá câu hỏi này?')"
                                   class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                   title="Xoá">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="p-10 text-center text-gray-400">
                            <i data-lucide="message-circle-question" class="w-10 h-10 mx-auto mb-2 opacity-30"></i>
                            <p class="text-sm">Chưa có câu hỏi nào. Nhấn "Thêm FAQ" để bắt đầu.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-dest" class="content-tab hidden">
        <div class="flex justify-end mb-4">
            <button class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Thêm Điểm đến
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <img src="https://images.unsplash.com/photo-1528127269322-539801943592?w=400"
                    class="w-full h-40 object-cover rounded-lg mb-4" />
                <h3 class="font-bold text-gray-900">Vịnh Hạ Long</h3>
                <p class="text-sm text-gray-500 mb-4">
                    Di sản thiên nhiên thế giới
                </p>
                <div class="flex gap-2">
                    <button class="p-2 border rounded hover:bg-gray-50">
                        <i data-lucide="pencil" class="w-4 h-4"></i></button><button
                        class="p-2 border rounded hover:bg-red-50 text-red-600">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-blog" class="content-tab hidden">
        <div class="flex justify-end mb-4">
            <button class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Thêm Bài viết
            </button>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4 text-sm font-medium text-gray-500">Ảnh</th>
                        <th class="p-4 text-sm font-medium text-gray-500">Tiêu đề</th>
                        <th class="p-4 text-sm font-medium text-gray-500">
                            Ngày đăng
                        </th>
                        <th class="p-4 text-right text-sm font-medium text-gray-500">
                            Hành động
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">
                            <img src="https://images.unsplash.com/photo-1583417319070-4a69db38a482?w=100"
                                class="w-12 h-12 object-cover rounded" />
                        </td>
                        <td class="p-4">Top 10 điểm đến hấp dẫn</td>
                        <td class="p-4 text-gray-600">10/11/2025</td>
                        <td class="p-4 text-right">
                            <button class="p-2 text-gray-500">
                                <i data-lucide="pencil" class="w-4 h-4"></i></button><button class="p-2 text-red-600">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- ===== MODAL FORM THÊM FAQ ===== -->
<div id="faqModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/40" onclick="closeFaqModal()"></div>

    <!-- Card -->
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                    <i data-lucide="message-circle-question" class="w-4 h-4 text-primary"></i>
                </div>
                <h3 id="faqModalTitle" class="text-base font-bold text-gray-800">Thêm câu hỏi mới</h3>
            </div>
            <button onclick="closeFaqModal()" class="p-1 rounded-lg hover:bg-gray-100 text-gray-400 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Form -->
        <form id="faqForm" method="POST" action="index.php?act=admin-faq-save">
            <input type="hidden" name="faq_id" id="faqId" value="">

            <div class="px-6 py-5 space-y-4">
                <!-- Câu hỏi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Câu hỏi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="cau_hoi" id="faqCauHoi" required
                        placeholder="VD: Làm thế nào để đặt tour?"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"
                    />
                </div>

                <!-- Câu trả lời -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Câu trả lời <span class="text-red-500">*</span>
                    </label>
                    <textarea name="tra_loi" id="faqTraLoi" required rows="4"
                        placeholder="Nhập nội dung trả lời chi tiết..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all resize-none"
                    ></textarea>
                </div>

                <!-- Trạng thái -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                    <select name="an_hien" id="faqAnHien"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
                        <option value="1">Hiển thị</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <button type="button" onclick="closeFaqModal()"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-100 transition-colors font-medium">
                    Huỷ
                </button>
                <button type="submit" name="luu_faq" value="1"
                    style="background:#0f4c81;"
                    class="flex-1 px-4 py-2.5 rounded-xl text-sm text-white font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Lưu FAQ
                </button>
            </div>
        </form>
    </div>
</div>
</div>

<script>
lucide.createIcons();

function openFaqModal(id, cauHoi, traLoi, anHien){
    document.getElementById('faqId').value     = id     || '';
    document.getElementById('faqCauHoi').value = cauHoi || '';
    document.getElementById('faqTraLoi').value = traLoi || '';
    document.getElementById('faqAnHien').value = anHien !== undefined ? anHien : 1;
    document.getElementById('faqModalTitle').textContent = id ? 'Sửa câu hỏi' : 'Thêm câu hỏi mới';
    document.getElementById('faqModal').style.display = 'flex';
    lucide.createIcons();
}
function closeFaqModal(){
    document.getElementById('faqModal').style.display = 'none';
    document.getElementById('faqForm').reset();
}

function switchTab(tab) {
    document
        .querySelectorAll(".content-tab")
        .forEach((el) => el.classList.add("hidden"));
    document.getElementById("tab-" + tab).classList.remove("hidden");

    // Chỉ còn lại 'faq' trong danh sách này
    ["faq"].forEach((t) => {
        const btn = document.getElementById("btn-" + t);
        if (btn) {
            if (t === tab) {
                btn.className = "px-4 py-2 rounded-md bg-primary text-white text-sm font-medium";
            } else {
                btn.className = "px-4 py-2 rounded-md text-gray-600 hover:bg-gray-100 text-sm font-medium";
            }
        }
    });
}
</script>
</body>

</html>