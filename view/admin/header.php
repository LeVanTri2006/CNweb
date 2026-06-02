<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
    <div class="flex items-center gap-4">
        <button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full">
            <i data-lucide="bell" class="w-5 h-5"></i>
        </button>
        <div class="relative">
            <button onclick="toggleUserMenu()" id="user-menu-button"
                class="flex items-center gap-2 p-1 rounded-lg hover:bg-gray-100 transition-colors focus:outline-none">
                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-primary font-bold">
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

                <a href="admin/logout.php"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Đăng xuất
                </a>
            </div>
        </div>
    </div>
</header>