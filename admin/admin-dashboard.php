<!-- <?php
    session_start();
    ob_start();
    if((isset($_SESSION['role']))&&($_SESSION['role']==1)){

    }else{
        header('location:login.php');
        
    }

?>


<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

    body {
        font-family: "Inter", sans-serif;
    }
    </style>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: "#0f4c81",
                    accent: "#ff9933",
                    background: "#f3f3f5",
                },
            },
        },
    };
    </script>
</head>

<body class="bg-background min-h-screen flex">
    <aside class="w-64 bg-primary text-white fixed h-full left-0 top-0 z-50 hidden lg:block">
        <div class="p-6 border-b border-white/10">
            <h1 class="text-xl font-bold">apexdesign.id.vn</h1>
            <p class="text-xs text-white/70 mt-1">Admin Dashboard</p>
        </div>
        <nav class="p-4 space-y-2">
            <a href="admin-dashboard.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-accent text-white shadow-md"><i
                    data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard</a>
            <a href="admin-tours.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="map-pin" class="w-5 h-5"></i> Quản lý Tours</a>
            <a href="admin-tickets.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="ticket" class="w-5 h-5"></i> Quản lý Vé</a>
            <a href="admin-bookings.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="calendar" class="w-5 h-5"></i> Quản lý Đặt chỗ</a>
            <a href="admin-users.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="users" class="w-5 h-5"></i> Người dùng</a>
            <a href="admin-contacts.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="message-square" class="w-5 h-5"></i> Liên hệ</a>
            <a href="admin-content.html"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white/80 hover:bg-white/10"><i
                    data-lucide="file-text" class="w-5 h-5"></i> Nội dung</a>
        </nav>
    </aside>

    <div class="flex-1 lg:ml-64">
        <header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
            <div class="flex items-center gap-4">
                <button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </button>
                <div class="relative">
                    <button onclick="toggleUserMenu()" id="user-menu-button"
                        class="flex items-center gap-2 p-1 rounded-lg hover:bg-gray-100 transition-colors focus:outline-none">
                        <div
                            class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-primary font-bold">
                            AD
                        </div>
                        <span class="text-sm font-medium hidden md:block">Admin</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                    </button>

                    <div id="user-dropdown"
                        class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 py-2 z-50 animate-in fade-in zoom-in duration-200">
                        <div class="px-4 py-3 border-b border-gray-100 mb-1">
                            <p class="text-sm font-bold text-gray-900">Tài khoản của tôi</p>
                            <p class="text-xs text-gray-500 truncate">
                                admin@apexdesign.id.vn
                            </p>
                        </div>

                        <a href="#"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">
                            Hồ sơ
                        </a>
                        <a href="#"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors">
                            Cài đặt
                        </a>

                        <div class="border-t border-gray-100 my-1"></div>

                        <a href="logout.php"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Đăng xuất
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Tổng doanh thu</p>
                            <h3 class="text-2xl font-bold text-gray-900">128,500,000đ</h3>
                        </div>
                        <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                            <i data-lucide="dollar-sign" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <span class="text-xs text-green-600 flex items-center gap-1"><i data-lucide="trending-up"
                            class="w-3 h-3"></i> +12.5%</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Booking mới</p>
                            <h3 class="text-2xl font-bold text-gray-900">24</h3>
                        </div>
                        <div class="p-2 bg-orange-50 text-orange-500 rounded-lg">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500">+8 hôm nay</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Người dùng mới</p>
                            <h3 class="text-2xl font-bold text-gray-900">156</h3>
                        </div>
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <span class="text-xs text-green-600 flex items-center gap-1"><i data-lucide="trending-up"
                            class="w-3 h-3"></i> +23 tuần
                        này</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Tin nhắn mới</p>
                            <h3 class="text-2xl font-bold text-gray-900">12</h3>
                        </div>
                        <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500">5 chưa đọc</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Doanh thu theo tháng</h3>
                    <div class="h-64 bg-gray-50 rounded-lg flex flex-col items-center justify-center text-gray-400">
                        <i data-lucide="bar-chart-2" class="w-12 h-12 mb-2"></i>
                        <p>Biểu đồ doanh thu (Placeholder)</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Người dùng mới đăng ký</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                                HV
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Hoàng Văn E</p>
                                <p class="text-xs text-gray-500">hoang@example.com</p>
                            </div>
                            <span class="text-xs text-gray-400">12/11/2025</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold">
                                VT
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Võ Thị F</p>
                                <p class="text-xs text-gray-500">vo@example.com</p>
                            </div>
                            <span class="text-xs text-gray-400">12/11/2025</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-700 font-bold">
                                ĐV
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Đặng Văn G</p>
                                <p class="text-xs text-gray-500">dang@example.com</p>
                            </div>
                            <span class="text-xs text-gray-400">11/11/2025</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
    // Hàm bật tắt menu và đổi màu nút
    function toggleUserMenu() {
        const menu = document.getElementById("user-dropdown");
        const button = document.getElementById("user-menu-button");

        // 1. Ẩn/Hiện menu
        menu.classList.toggle("hidden");

        // 2. Bật/Tắt màu cam cho nút
        // bg-orange-100: Màu nền cam nhạt
        // text-orange-600: Màu chữ cam đậm
        button.classList.toggle("bg-orange-500");
        // button.classList.toggle("text-orange-600");
    }

    // Xử lý sự kiện click ra ngoài
    document.addEventListener("click", function(event) {
        const menu = document.getElementById("user-dropdown");
        const button = document.getElementById("user-menu-button");

        // Nếu click không nằm trong menu VÀ không nằm trong nút bấm
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            // 1. Ẩn menu
            menu.classList.add("hidden");

            // 2. Xóa màu cam (trở về màu trắng/xám mặc định)
            button.classList.remove("bg-orange-100", "text-orange-600");
        }
    });

    lucide.createIcons();
    </script>
</body>

</html> -->