<main class="p-6">
    <div class="flex gap-2 mb-6 bg-white p-1 rounded-lg w-fit border border-gray-100">
        <button onclick="switchTab('faq')" id="btn-faq"
            class="px-4 py-2 rounded-md bg-primary text-white text-sm font-medium">
            FAQ
        </button>
        <button onclick="switchTab('dest')" id="btn-dest"
            class="px-4 py-2 rounded-md text-gray-600 hover:bg-gray-100 text-sm font-medium">
            Điểm đến
        </button>
        <button onclick="switchTab('blog')" id="btn-blog"
            class="px-4 py-2 rounded-md text-gray-600 hover:bg-gray-100 text-sm font-medium">
            Blog
        </button>
    </div>

    <div id="tab-faq" class="content-tab block">
        <div class="flex justify-end mb-4">
            <button class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Thêm FAQ
            </button>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4 text-sm font-medium text-gray-500">Câu hỏi</th>
                        <th class="p-4 text-sm font-medium text-gray-500">
                            Câu trả lời
                        </th>
                        <th class="p-4 text-right text-sm font-medium text-gray-500">
                            Hành động
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">Làm thế nào để đặt tour?</td>
                        <td class="p-4 text-gray-600 max-w-md truncate">
                            Bạn có thể đặt tour trực tiếp trên website...
                        </td>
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
</div>

<script>
lucide.createIcons();

function switchTab(tab) {
    document
        .querySelectorAll(".content-tab")
        .forEach((el) => el.classList.add("hidden"));
    document.getElementById("tab-" + tab).classList.remove("hidden");

    // Reset buttons
    ["faq", "dest", "blog"].forEach((t) => {
        const btn = document.getElementById("btn-" + t);
        if (t === tab) {
            btn.className =
                "px-4 py-2 rounded-md bg-primary text-white text-sm font-medium";
        } else {
            btn.className =
                "px-4 py-2 rounded-md text-gray-600 hover:bg-gray-100 text-sm font-medium";
        }
    });
}
</script>
</body>

</html>