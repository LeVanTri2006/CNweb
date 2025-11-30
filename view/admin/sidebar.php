<?php
    
    $act = isset($_GET['act']) ? $_GET['act'] : 'admin-dashboard';

    // 2. Định nghĩa 2 kiểu style cho menu
    // Style Active (Màu cam, chữ trắng, có bóng)
    $style_active = "bg-accent text-white shadow-md";
    
    // Style Mặc định (Chữ trắng mờ, hover vào mới sáng nền)
    $style_default = "text-white/80 hover:bg-white/10";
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

    .modal {
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease-in-out;
    }

    .modal.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        transform: scale(0.95);
        transition: all 0.3s ease-in-out;
    }

    .modal.active .modal-content {
        transform: scale(1);
    }

    /* Custom Scrollbar for Modal */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #aaa;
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

            <a href="index.php?act=admin-dashboard"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-dashboard') ? $style_active : $style_default; ?>">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>

            <a href="index.php?act=admin-tours"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-tours') ? $style_active : $style_default; ?>">
                <i data-lucide="map-pin" class="w-5 h-5"></i> Quản lý Tours
            </a>

            <a href="index.php?act=admin-tickets"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-tickets') ? $style_active : $style_default; ?>">
                <i data-lucide="ticket" class="w-5 h-5"></i> Quản lý Vé
            </a>

            <a href="index.php?act=admin-bookings"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-bookings') ? $style_active : $style_default; ?>">
                <i data-lucide="calendar" class="w-5 h-5"></i> Quản lý Đặt chỗ
            </a>

            <a href="index.php?act=admin-users"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-users') ? $style_active : $style_default; ?>">
                <i data-lucide="users" class="w-5 h-5"></i> Người dùng
            </a>

            <a href="index.php?act=admin-contacts"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-contacts') ? $style_active : $style_default; ?>">
                <i data-lucide="message-square" class="w-5 h-5"></i> Liên hệ
            </a>

            <a href="index.php?act=admin-content"
                class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo ($act == 'admin-content') ? $style_active : $style_default; ?>">
                <i data-lucide="file-text" class="w-5 h-5"></i> Nội dung
            </a>
        </nav>
    </aside>

    <div class="flex-1 lg:ml-64">