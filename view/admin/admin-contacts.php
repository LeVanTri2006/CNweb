<main class="p-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i><input type="text"
                    placeholder="Tìm kiếm tin nhắn..." class="w-full pl-10 p-2 border rounded-lg" />
            </div>
            <select class="p-2 border rounded-lg">
                <option>Tất cả</option>
                <option>Mới</option>
                <option>Đã đọc</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-medium text-gray-500">Người gửi</th>
                    <th class="p-4 font-medium text-gray-500">Email</th>
                    <th class="p-4 font-medium text-gray-500">Chủ đề</th>
                    <th class="p-4 font-medium text-gray-500">Ngày gửi</th>
                    <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                    <th class="p-4 text-right font-medium text-gray-500">
                        Hành động
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <tr class="bg-blue-50/50 hover:bg-blue-50 transition">
                    <td class="p-4 font-medium">Nguyễn Văn A</td>
                    <td class="p-4">nguyenvana@example.com</td>
                    <td class="p-4 font-medium">Hỏi về tour Hạ Long</td>
                    <td class="p-4">12/11/2025 10:30</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-accent text-white rounded-full text-xs">Mới</span>
                    </td>
                    <td class="p-4 text-right">
                        <button class="p-2 text-gray-500 hover:text-primary">
                            <i data-lucide="eye" class="w-4 h-4"></i></button><button class="p-2 text-primary">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-4">Trần Thị B</td>
                    <td class="p-4">tranthib@example.com</td>
                    <td class="p-4">Chính sách hoàn tiền</td>
                    <td class="p-4">11/11/2025 15:45</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-gray-200 text-gray-600 rounded-full text-xs">Đã đọc</span>
                    </td>
                    <td class="p-4 text-right">
                        <button class="p-2 text-gray-500 hover:text-primary">
                            <i data-lucide="eye" class="w-4 h-4"></i></button><button class="p-2 text-primary">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>
</div>
<script>
lucide.createIcons();
</script>
</body>

</html>