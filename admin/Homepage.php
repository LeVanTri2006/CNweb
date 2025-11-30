<?php
    session_start();

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trang chủ - TravelHub</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: "#0f4c81", // Xanh đậm (Nút tìm kiếm)
                    accent: "#ff9933", // Cam (Nút Active)
                },
                fontFamily: {
                    sans: ["Inter", "sans-serif"],
                },
            },
        },
    };
    </script>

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
            <a href="index.html" class="flex items-center gap-2">
                <div class="bg-primary p-2 rounded-lg">
                    <i data-lucide="plane" class="text-white w-6 h-6"></i>
                </div>
                <span class="text-primary font-bold text-lg">apexdesign.id.vn</span>
            </a>

            <div class="hidden md:flex gap-8">
                <a href="index.html" class="text-primary font-medium border-b-2 border-primary">Trang chủ</a>
                <a href="tours.html" class="text-gray-700 hover:text-primary transition-colors">Tour du lịch</a>
                <a href="tickets.html" class="text-gray-700 hover:text-primary transition-colors">Vé vui chơi</a>
                <a href="flights.html" class="text-gray-700 hover:text-primary transition-colors">Vé máy bay</a>
                <a href="contact.html" class="text-gray-700 hover:text-primary transition-colors">Liên hệ</a>
            </div>

            <div class="hidden md:flex items-center gap-4">
                <?php
            if(isset($_SESSION['role']) && ($_SESSION['role'] == 0)) {
                $name=isset($_SESSION['name'])?$_SESSION['name']:"Bạn";
                echo '<span class="text-gray-700 font-medium">Xin chào!'.$name.'</span>';
                echo '<a href="logout.php" class="px-5 py-2.5 border border-red-500 text-red-500 rounded-lg hover:bg-red-50 transition-colors font-medium">Đăng xuất</a>';
            } else {
        ?>
                <a href="./login.php" class="text-primary font-bold hover:text-[#0d3f6b] transition-colors">Đăng
                    nhập</a>
                <a href="register.html"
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
                <a href="index.html" class="text-gray-700 font-medium py-2 border-b">Trang chủ</a>
                <a href="tours.html" class="text-gray-700 font-medium py-2 border-b">Tour du lịch</a>
                <a href="tickets.html" class="text-gray-700 font-medium py-2 border-b">Vé vui chơi</a>
                <a href="flights.html" class="text-gray-700 font-medium py-2 border-b">Vé máy bay</a>
                <a href="contact.html" class="text-gray-700 font-medium py-2 border-b">Liên hệ</a>
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <a href="./login.php"
                        class="text-center py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-bold bg-white">Đăng
                        nhập</a>
                    <a href="register.html"
                        class="text-center py-3 bg-accent text-white rounded-lg hover:bg-[#e68a2e] font-bold shadow-md">Đăng
                        ký</a>
                </div>
            </div>
        </div>
    </div>

    <section class="relative min-h-[700px] flex items-center justify-center">
        <div class="absolute inset-0">
            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                <source src="../243698_medium (online-video-cutter.com).mp4" type="video/mp4" />
            </video>
            <div class="absolute inset-0 bg-black/5"></div>
        </div>

        <div class="relative z-10 text-center text-white px-4 w-full max-w-6xl mx-auto py-16">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-2xl tracking-tight">
                Khám phá Việt Nam cùng chúng tôi
            </h1>
            <p class="text-lg md:text-xl mb-12 drop-shadow-lg max-w-2xl mx-auto text-gray-100">
                Trải nghiệm du lịch trọn vẹn với hàng ngàn tour, vé máy bay và điểm
                đến hấp dẫn
            </p>

            <div class="bg-white/10 border-t border-white/20 rounded-3xl p-6 md:p-8 shadow-2xl">
                <div class="flex flex-wrap justify-center gap-3 mb-8">
                    <button onclick="switchTab('flights')" id="btn-flights"
                        class="tab-btn flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-white text-gray-700 hover:bg-gray-100">
                        <i data-lucide="plane" class="w-5 h-5"></i> Vé máy bay
                    </button>

                    <button onclick="switchTab('tours')" id="btn-tours"
                        class="tab-btn active flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-[#ff9933] text-white shadow-lg">
                        <i data-lucide="palmtree" class="w-5 h-5"></i> Tour du lịch
                    </button>

                    <button onclick="switchTab('tickets')" id="btn-tickets"
                        class="tab-btn flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-white text-gray-700 hover:bg-gray-100">
                        <i data-lucide="ticket" class="w-5 h-5"></i> Vé vui chơi
                    </button>
                </div>

                <div class="w-full">
                    <div id="form-flights" class="tab-content hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="relative">
                            <i data-lucide="map-pin" class="input-icon"></i>
                            <input type="text" placeholder="Điểm đi" class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="map-pin" class="input-icon"></i>
                            <input type="text" placeholder="Điểm đến" class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="calendar" class="input-icon"></i>
                            <input type="text" onfocus="(this.type='date')" placeholder="Ngày đi"
                                class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="calendar" class="input-icon"></i>
                            <input type="text" onfocus="(this.type='date')" placeholder="Ngày về"
                                class="search-input" />
                        </div>
                    </div>

                    <div id="form-tours" class="tab-content grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="relative">
                            <i data-lucide="map-pin" class="input-icon"></i>
                            <input type="text" placeholder="Điểm đến" class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="calendar" class="input-icon"></i>
                            <input type="text" onfocus="(this.type='date')" placeholder="Ngày khởi hành"
                                class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="users" class="input-icon"></i>
                            <select class="search-input appearance-none cursor-pointer">
                                <option>Số lượng người</option>
                                <option>1 người</option>
                                <option>2 người</option>
                                <option>Nhóm 3-5 người</option>
                            </select>
                        </div>
                    </div>

                    <div id="form-tickets" class="tab-content hidden grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="relative">
                            <i data-lucide="map-pin" class="input-icon"></i>
                            <input type="text" placeholder="Địa điểm" class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="calendar" class="input-icon"></i>
                            <input type="text" onfocus="(this.type='date')" placeholder="Ngày sử dụng"
                                class="search-input" />
                        </div>
                        <div class="relative">
                            <i data-lucide="ticket" class="input-icon"></i>
                            <select class="search-input appearance-none cursor-pointer">
                                <option>Loại vé</option>
                                <option>Công viên giải trí</option>
                                <option>Bảo tàng & Di tích</option>
                                <option>Show diễn</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-8 w-full">
                    <button
                        class="w-full py-4 bg-[#0f4c81] text-white rounded-xl hover:bg-[#0d3f6b] flex items-center justify-center gap-2 font-bold text-lg shadow-lg hover:shadow-xl transition-all">
                        <i data-lucide="search" class="w-6 h-6"></i> Tìm kiếm ngay
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">
            Tour du lịch hot nhất
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div
                class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1720777366540-ca547cbddfa1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2 text-gray-900">Tour Đà Nẵng - Hội An</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline"></i> 3N2Đ
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-accent font-bold">4.999.000 VNĐ</span><span
                            class="text-sm flex items-center gap-1"><i data-lucide="star"
                                class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                            4.8</span>
                    </div>
                    <button
                        class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                        Xem chi tiết
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2 text-gray-900">
                        Tour Phú Quốc Nghỉ Dưỡng
                    </h3>
                    <p class="text-sm text-gray-600 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline"></i> 4N3Đ
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-accent font-bold">6.999.000 VNĐ</span><span
                            class="text-sm flex items-center gap-1"><i data-lucide="star"
                                class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                            4.9</span>
                    </div>
                    <button
                        class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                        Xem chi tiết
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2 text-gray-900">Tour Hà Giang Mùa Hoa</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline"></i> 3N2Đ
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-accent font-bold">3.999.000 VNĐ</span><span
                            class="text-sm flex items-center gap-1"><i data-lucide="star"
                                class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                            4.7</span>
                    </div>
                    <button
                        class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                        Xem chi tiết
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1705803420366-58334fd4df1b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2 text-gray-900">Tour Nhật Bản Mùa Xuân</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        <i data-lucide="calendar" class="w-4 h-4 inline"></i> 5N4Đ
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-accent font-bold">25.999.000 VNĐ</span><span
                            class="text-sm flex items-center gap-1"><i data-lucide="star"
                                class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                            5.0</span>
                    </div>
                    <button
                        class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                        Xem chi tiết
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">
                Những điểm đến không thể bỏ lỡ
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="md:col-span-2 relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1720777366540-ca547cbddfa1"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Đà Nẵng</h3>
                            <p class="text-sm">233 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1586595276832-b6840c79bdfc"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Đà Lạt</h3>
                            <p class="text-sm">156 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1670313463553-be7b032fe735"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Quy Nhơn</h3>
                            <p class="text-sm">89 khách sạn</p>
                        </div>
                    </div>
                </div>

                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1663159935126-4bb481e70016"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Vũng Tàu</h3>
                            <p class="text-sm">178 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Phú Quốc</h3>
                            <p class="text-sm">245 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2 relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1533002832-1721d16b4bb9"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Nha Trang</h3>
                            <p class="text-sm">321 khách sạn</p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1702744228739-0123d6e79871"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Phan Thiết</h3>
                            <p class="text-sm">173 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Phú Yên</h3>
                            <p class="text-sm">112 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Hà Giang</h3>
                            <p class="text-sm">67 khách sạn</p>
                        </div>
                    </div>
                </div>

                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1665905905591-fb66b0496481"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Sapa</h3>
                            <p class="text-sm">95 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1664650440553-ab53804814b3"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Hội An</h3>
                            <p class="text-sm">198 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1686766219304-5e2fb0df9d2d"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Ninh Bình</h3>
                            <p class="text-sm">142 khách sạn</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1560113781-cb0bddd6772b"
                        class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                        <div>
                            <h3 class="text-xl font-bold">Hạ Long</h3>
                            <p class="text-sm">287 khách sạn</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">
                Cẩm nang du lịch
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48">
                        <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                            class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold mb-2 text-gray-900">
                            Top 10 điểm đến hấp dẫn năm 2025
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                            chuyến đi của bạn...
                        </p>
                        <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48">
                        <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                            class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold mb-2 text-gray-900">
                            Kinh nghiệm du lịch tiết kiệm
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                            chuyến đi của bạn...
                        </p>
                        <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48">
                        <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                            class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold mb-2 text-gray-900">
                            Cẩm nang du lịch Đà Nẵng
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                            chuyến đi của bạn...
                        </p>
                        <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        <a href="tel:1900XXXX" class="group relative w-20 h-20 flex items-center justify-center">
            <div
                class="absolute inset-0 w-20 h-20 rounded-full border-2 border-dashed border-[#0f4c81] rotating-border">
            </div>
            <div
                class="relative w-14 h-14 bg-white rounded-full shadow-lg flex items-center justify-center p-2 hover:scale-110 transition-all">
                <img src="https://tse2.mm.bing.net/th?id=OIP.sGLGsaO5c5x9or89TTJ6dQAAAA&pid=Api&P=0&h=220"
                    class="w-full h-full object-contain" />
            </div>
        </a>
        <a href="https://zalo.me/" class="group relative w-20 h-20 flex items-center justify-center">
            <div
                class="absolute inset-0 w-20 h-20 rounded-full border-2 border-dashed border-[#0f4c81] rotating-border">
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