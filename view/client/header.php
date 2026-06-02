<?php
// Khai báo mặc định để tránh báo lỗi IDE/editor (Undefined variable)
if (!isset($act)) {
    $act = 'home';
}
?>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="57x57" href="../../ico/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../ico/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../ico/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../ico/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114 " href="../../ico/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120 " href="../../ico/apple-icon-120x120.png ">
    <link rel="apple-touch-icon" sizes="144x144" href="../../ico/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../ico/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../ico/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../../ico/android-icon-192x192.png">
    <link rel="icon" type="image/png " sizes="32x32" href="../../ico/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../ico/favicon-96x96.png">
    <link rel="biểu tượng" loại="hình ảnh/png" kích thước="16x16" href="../../ico/favicon-16x16.png">
    <link rel="bản kê khai" href="../../ico/manifest.json">
    <meta name="msapplication-TileColor" nội dung="#ffffff">
    <meta name="msapplication-TileImage" nội dung="./ico/ms-icon-144x144.png">
    <meta name="theme-color" nội dung="#ffffff">



    <title><?php echo isset($pageTitle) ? $pageTitle : 'TravelHub - Du lịch trọn vẹn'; ?></title>
    <link href="./assets/css/main.css" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>


    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <style>
    body {
        font-family: "Inter", sans-serif;
    }

    /* Animation xoay viền nút gọi */
    .rotating-border {
        animation: spin-border 8s linear infinite;
    }

    @keyframes spin-border {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .group:hover .group-hover\:scale-110 {
        transform: scale(1.1);
    }

    /* CSS cho icon trong input */
    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        /* gray-500 */
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Style cho Input để giống hình mẫu */
    .search-input {
        width: 100%;
        padding-left: 3rem;
        /* Chừa chỗ cho icon */
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-radius: 0.75rem;
        /* Bo góc rounded-xl */
        background-color: white;
        color: #374151;
        /* gray-700 */
        outline: none;
        border: 1px solid transparent;
        transition: all 0.2s;
    }

    .search-input:focus {
        ring: 2px;
        ring-color: #ff9933;
    }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col pt-16">
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="index.php?act=home" class="flex items-center gap-2">
                <div class="bg-primary p-2 rounded-lg">
                    <i data-lucide="plane" class="text-white w-6 h-6"></i>
                </div>
                <span class="text-primary font-bold text-lg">apexdesign.id.vn</span>
            </a>

            <div class="hidden md:flex gap-8">
                <?php
                        $act_style = "text-primary font-medium border-b-2 border-primary";
                        $def_style = "text-gray-700 hover:text-primary transition-colors";
                ?>

                <a href="index.php?act=home" class="<?php echo ($act == 'home') ? $act_style : $def_style; ?>">
                    Trang chủ
                </a>

                <a href="index.php?act=tours" class="<?php echo ($act == 'tours') ? $act_style : $def_style; ?>">
                    Tour du lịch
                </a>

                <!-- <a href="index.php?act=tickets" class="<?php echo ($act == 'tickets') ? $act_style : $def_style; ?>">
                    Vé vui chơi
                </a> -->

                <a href="index.php?act=flights" class="<?php echo ($act == 'flights') ? $act_style : $def_style; ?>">
                    Vé máy bay
                </a>

                <a href="index.php?act=contact" class="<?php echo ($act == 'contact') ? $act_style : $def_style; ?>">
                    Liên hệ
                </a>
            </div>
            <div class="hidden md:flex items-center gap-4">

                <a href="index.php?act=my-orders" class="hover:text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" style="color: red;"
                        fill="currentColor" class="bi bi-cart2" viewBox="0 0 16 16">
                        <path
                            d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                    </svg>
                </a>


                <?php
            if(isset($_SESSION['role']) && ($_SESSION['role'] == 0)) {
                $name = isset($_SESSION['name']) ? $_SESSION['name'] : "Bạn";
                echo '<span class="text-gray-700 font-medium">Xin chào, '.$name.'</span>';
                // ĐÃ SỬA: admin/logut.php -> logout.php
                echo '<a href="admin/logout.php" class="px-5 py-2.5 border border-red-500 text-red-500 rounded-lg hover:bg-red-50 transition-colors font-medium">Đăng xuất</a>';
            } else {
        ?>
                <a href="admin/login.php" class="text-primary font-bold hover:text-[#0d3f6b] transition-colors">Đăng
                    nhập</a>
                <a href="admin/register.php"
                    class="px-5 py-2.5 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors shadow-md font-medium">Đăng
                    ký</a>
                <?php } ?>
            </div>

            <button class="md:hidden p-2" onclick="toggleMobileMenu()">
                <i data-lucide="menu" class="w-6 h-6 text-gray-700"></i>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden">
        <div class="bg-white w-3/4 h-full shadow-xl p-4 transform transition-transform">
            <div class="flex justify-between items-center mb-8">
                <span class="text-primary font-bold text-lg">Menu</span>
                <button onclick="toggleMobileMenu()" class="p-2">
                    <i data-lucide="x" class="w-6 h-6 text-gray-700"></i>
                </button>
            </div>
            <div class="flex flex-col gap-4">
                <a href="index.php?act=home" class="text-gray-700 font-medium py-2 border-b">Trang chủ</a>
                <a href="index.php?act=tours" class="text-gray-700 font-medium py-2 border-b">Tour du lịch</a>
                <a href="index.php?act=tickets" class="text-gray-700 font-medium py-2 border-b">Vé vui chơi</a>
                <a href="index.php?act=flights" class="text-gray-700 font-medium py-2 border-b">Vé máy bay</a>
                <a href="index.php?act=contact" class="text-gray-700 font-medium py-2 border-b">Liên hệ</a>
                <a href="index.php?act=my-orders" class="text-gray-700 font-medium py-2 border-b">
                    Đơn hàng
                </a>


                <?php if(isset($_SESSION['role']) && ($_SESSION['role'] == 0)) { ?>
                <a href="admin/logout.php"
                    class="text-center py-3 border border-red-500 text-red-500 rounded-lg hover:bg-red-50 font-bold bg-white mt-4">Đăng
                    xuất</a>
                <?php } else { ?>
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <a href="../../login.php"
                        class="text-center py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-bold bg-white">Đăng
                        nhập</a>
                    <a href="register.html"
                        class="text-center py-3 bg-accent text-white rounded-lg hover:bg-[#e68a2e] font-bold shadow-md">Đăng
                        ký</a>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>