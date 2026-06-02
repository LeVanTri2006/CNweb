<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<main class="p-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="index.php?act=admin-content" class="hover:text-primary transition-colors">Quản lý nội dung</a>
        <i data-lucide="chevron-right" class="w-4 h-4"></i>
        <span class="text-gray-800 font-medium">Sửa câu hỏi FAQ</span>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                <div class="w-9 h-9 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i data-lucide="message-circle-question" class="w-5 h-5 text-primary"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">Sửa câu hỏi FAQ</h2>
                    <p class="text-xs text-gray-400">ID: #<?php echo $faq_edit['id']; ?></p>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="index.php?act=admin-faq-save">
                <input type="hidden" name="faq_id" value="<?php echo $faq_edit['id']; ?>">

                <div class="px-6 py-6 space-y-5">
                    <!-- Câu hỏi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Câu hỏi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="cau_hoi" required
                            value="<?php echo htmlspecialchars($faq_edit['cau_hoi']); ?>"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"
                        />
                    </div>

                    <!-- Câu trả lời -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Câu trả lời <span class="text-red-500">*</span>
                        </label>
                        <textarea name="tra_loi" required rows="6"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all resize-none"
                        ><?php echo htmlspecialchars($faq_edit['tra_loi']); ?></textarea>
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Trạng thái</label>
                        <select name="an_hien"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
                            <option value="1" <?php echo $faq_edit['an_hien']==1 ? 'selected' : ''; ?>>Hiển thị</option>
                            <option value="0" <?php echo $faq_edit['an_hien']==0 ? 'selected' : ''; ?>>Ẩn</option>
                        </select>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50">
                    <a href="index.php?act=admin-content"
                        class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-100 transition-colors font-medium text-center">
                        ← Huỷ, quay lại
                    </a>
                    <button type="submit" name="luu_faq" value="1"
                        style="background:#0f4c81;"
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm text-white font-semibold hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
</div>
<script>
lucide.createIcons();
</script>
</body>
</html>
