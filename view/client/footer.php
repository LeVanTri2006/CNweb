<footer class="bg-gray-900 text-gray-300 mt-auto py-12 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <div class="flex items-center gap-2 mb-4">
                <div class="bg-primary p-2 rounded-lg">
                    <i data-lucide="plane" class="text-white"></i>
                </div>
                <span class="text-white font-bold text-xl">apexdesign.id.vn</span>
            </div>
            <p class="text-sm leading-relaxed text-gray-400">
                Đối tác du lịch tin cậy của bạn. Khám phá thế giới với những tour du
                lịch tuyệt vời.
            </p>
        </div>
        <div>
            <h3 class="text-white font-bold mb-4 text-lg">Liên kết nhanh</h3>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="index.html" class="hover:text-accent">Trang chủ</a>
                </li>
                <li>
                    <a href="tours.html" class="hover:text-accent">Tour du lịch</a>
                </li>
                <li>
                    <a href="tickets.html" class="hover:text-accent">Vé vui chơi</a>
                </li>
                <li>
                    <a href="flights.html" class="hover:text-accent">Vé máy bay</a>
                </li>
                <li>
                    <a href="contact.html" class="hover:text-accent">Liên hệ</a>
                </li>
            </ul>
        </div>
        <div>
            <h3 class="text-white font-bold mb-4 text-lg">Hỗ trợ khách hàng</h3>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="#" class="hover:text-accent">Câu hỏi thường gặp</a>
                </li>
                <li>
                    <a href="#" class="hover:text-accent">Chính sách hoàn hủy</a>
                </li>
                <li>
                    <a href="#" class="hover:text-accent">Chính sách bảo mật</a>
                </li>
                <li>
                    <a href="#" class="hover:text-accent">Điều khoản sử dụng</a>
                </li>
            </ul>
        </div>
        <div>
            <h3 class="text-white font-bold mb-4 text-lg">Thông tin liên hệ</h3>
            <ul class="space-y-3 text-sm">
                <li class="flex items-start gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5 text-accent"></i>
                    <span>123 Nguyễn Văn Linh, Thành Phố Đà Nẵng</span>
                </li>
                <li class="flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5 text-accent"></i>
                    <span>1900 XXXX</span>
                </li>
                <li class="flex items-center gap-2">
                    <i data-lucide="mail" class="w-5 h-5 text-accent"></i>
                    <span>hotro@apexdesign.id.vn</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="text-center text-sm mt-12 border-t border-gray-800 pt-8 text-gray-500">
        © 2025 apexdesign.id.vn. Tất cả các quyền được bảo lưu.
    </div>
</footer>

<div class="fixed right-6 bottom-6 z-40 flex flex-col gap-6">
    <a href="tel:0775109883" class="group relative w-20 h-20 flex items-center justify-center">
        <div class="absolute inset-0 w-20 h-20 rounded-full border-2 border-dashed border-[#0f4c81] rotating-border">
        </div>
        <div
            class="relative w-14 h-14 bg-white rounded-full shadow-lg flex items-center justify-center p-2 hover:scale-110 transition-all">
            <img src="https://tse2.mm.bing.net/th?id=OIP.sGLGsaO5c5x9or89TTJ6dQAAAA&pid=Api&P=0&h=220"
                class="w-full h-full object-contain" />
        </div>
    </a>
    <a href="http://zaloapp.com/qr/p/14jimwss1179r" class="group relative w-20 h-20 flex items-center justify-center">
        <div class="absolute inset-0 w-20 h-20 rounded-full border-2 border-dashed border-[#0f4c81] rotating-border">
        </div>
        <div
            class="relative w-14 h-14 bg-white rounded-full shadow-lg flex items-center justify-center p-2 hover:scale-110 transition-all">
            <img src="https://tse2.mm.bing.net/th?id=OIP.fwMIZah7Xf94CZUvv_zycwHaHB&pid=Api&P=0&h=220"
                class="w-full h-full object-contain" />
        </div>
    </a>
</div>

<script>
lucide.createIcons();

function switchTab(tabId) {
    // 1. Ẩn tất cả form (Xóa class grid để ẩn hoàn toàn khỏi layout)
    document.querySelectorAll(".tab-content").forEach((el) => {
        el.classList.add("hidden");
        el.classList.remove("grid"); // Quan trọng để tránh chồng chéo
    });

    // 2. Reset trạng thái nút
    document.querySelectorAll(".tab-btn").forEach((btn) => {
        btn.classList.remove(
            "active",
            "bg-[#ff9933]",
            "text-white",
            "shadow-lg"
        );
        btn.classList.add("bg-white", "text-gray-700", "hover:bg-gray-100");
    });

    // 3. Hiện form được chọn
    const activeForm = document.getElementById("form-" + tabId);
    activeForm.classList.remove("hidden");
    activeForm.classList.add("grid"); // Thêm lại grid để hiện đúng layout

    // 4. Active nút được chọn
    const activeBtn = document.getElementById("btn-" + tabId);
    activeBtn.classList.remove(
        "bg-white",
        "text-gray-700",
        "hover:bg-gray-100"
    );
    activeBtn.classList.add(
        "active",
        "bg-[#ff9933]",
        "text-white",
        "shadow-lg"
    );
}

function toggleMobileMenu() {
    const menu = document.getElementById("mobile-menu");
    menu.classList.toggle("hidden");
}
</script>
</body>

</html>