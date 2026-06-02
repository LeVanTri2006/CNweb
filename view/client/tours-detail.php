<?php
// Khai báo mặc định để tránh báo lỗi IDE/editor (Undefined variable)
if (!isset($tour_detail)) {
    $tour_detail = [];
}
if (!isset($highlights)) {
    $highlights = [];
}
if (!isset($itinerary)) {
    $itinerary = [];
}
if (!isset($included)) {
    $included = [];
}
if (!isset($excluded)) {
    $excluded = [];
}
if (!isset($gallery)) {
    $gallery = [];
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chi tiết Tour - TravelHub</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: "#0f4c81",
                    accent: "#ff9933",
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

    /* Ẩn thanh cuộn */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Animation Modal */
    .modal {
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease-in-out;
    }

    .modal.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        transform: scale(0.95);
        transition: all 0.2s ease-in-out;
    }

    .modal.active .modal-content {
        transform: scale(1);
    }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col pt-16">
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="index.php?act=home" class="flex items-center gap-2">
                <div class="bg-primary p-2 rounded-lg">
                    <i data-lucide="plane" class="text-white w-6 h-6"></i>
                </div>
                <span class="text-primary font-bold text-lg">apexdesign.id.vn</span>
            </a>
            <div class="hidden md:flex gap-8">
                <a href="index.php?act=home" class="text-gray-700 hover:text-primary transition-colors">Trang chủ</a>
                <a href="index.php?act=tours" class="text-primary font-medium border-b-2 border-primary">Tour du
                    lịch</a>
                <a href="index.php?act=tickets" class="text-gray-700 hover:text-primary transition-colors">Vé vui
                    chơi</a>
                <a href="index.php?act=flights" class="text-gray-700 hover:text-primary transition-colors">Vé máy
                    bay</a>
                <a href="index.php?act=contact" class="text-gray-700 hover:text-primary transition-colors">Liên hệ</a>
            </div>
            <div class="hidden md:flex items-center gap-4">
                <?php if (isset($_SESSION['name']) && !empty($_SESSION['name'])): ?>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Xin chào,</p>
                        <p class="font-bold text-primary"><?= $_SESSION['name'] ?></p>
                    </div>

                    <a href="admin/logout.php"
                        class="text-sm text-red-500 hover:text-red-700 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                        <i data-lucide="log-out" class="w-4 h-4 inline-block"></i>
                    </a>
                </div>

                <?php else: ?>

                <a href="admin/login.php" class="text-primary font-bold hover:text-[#0d3f6b]">Đăng nhập</a>
                <a href="admin/register.php"
                    class="px-5 py-2.5 bg-accent text-white rounded-lg hover:bg-[#e68a2e] shadow-md font-medium">
                    Đăng ký
                </a>

                <?php endif; ?>
            </div>
            <button class="md:hidden p-2">
                <i data-lucide="menu" class="w-6 h-6 text-gray-700"></i>
            </button>
        </div>
    </nav>

    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <a href="index.php?act=tours"
                class="flex items-center gap-2 text-gray-600 hover:text-primary transition-colors">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
                <span>Quay lại danh sách tour</span>
            </a>
        </div>
    </div>

    <div class="bg-white pb-12">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-3">
                            <?= $tour_detail['ten_tour'] ?>
                        </h1>
                        <div class="flex items-center gap-3 text-sm">
                            <div
                                class="bg-green-600 text-white px-3 py-1 rounded-lg inline-flex items-center gap-1 font-medium">
                                <span><?= $tour_detail['danh_gia'] ?></span>
                                <span>Tuyệt vời</span>
                            </div>
                            <span class="text-gray-500">|<?= $tour_detail['so_luot_danh_gia'] ?> đánh giá</span>
                            <span
                                class="bg-accent text-white px-3 py-1 rounded-full text-xs"><?= $tour_detail['danh_muc'] ?></span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="relative h-[400px] rounded-xl overflow-hidden group shadow-lg">

                            <img id="main-image" src="<?= $tour_detail['anh_dai_dien'] ?>"
                                class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" />

                            <div class="absolute top-4 right-4 flex gap-2">
                                <button class="bg-white/90 p-2 rounded-full shadow hover:bg-white">
                                    <i data-lucide="share-2" class="w-5 h-5 text-gray-700"></i>
                                </button>
                                <button class="bg-white/90 p-2 rounded-full shadow hover:bg-white">
                                    <i data-lucide="heart" class="w-5 h-5 text-gray-700"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2" id="gallery-thumbs"></div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-50 p-2 rounded-lg">
                                    <i data-lucide="map-pin" class="w-6 h-6 text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Điểm đến</p>
                                    <p class="font-medium text-gray-900"><?= $tour_detail['dia_diem'] ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-50 p-2 rounded-lg">
                                    <i data-lucide="clock" class="w-6 h-6 text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Thời gian</p>
                                    <p class="font-medium text-gray-900"><?= $tour_detail['thoi_gian'] ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-50 p-2 rounded-lg">
                                    <i data-lucide="users" class="w-6 h-6 text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Quy mô</p>
                                    <p class="font-medium text-gray-900"><?= $tour_detail['so_nguoi_toi_da'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Mô tả tour</h2>
                        <p class="text-gray-600 leading-relaxed text-justify">
                            <?= $tour_detail['mo_ta_chi_tiet'] ?>
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Điểm nổi bật</h2>
                        <ul class="space-y-3">
                            <?php
                            foreach($highlights as $hl){
                                echo '
                                <li class="flex items-start gap-3">
                                <i data-lucide="check" class="w-5 h-5 text-green-600 mt-0.5 shrink-0"></i><span
                                    class="text-gray-600">'.$hl['noi_dung'].'</span>
                            </li>
                                ';
                            }
                           ?>
                        </ul>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">
                            Lịch trình chi tiết
                        </h2>
                        <div class="space-y-8">
                            <?php foreach($itinerary as $day): ?>
                            <div class="relative pl-8 border-l-2 border-gray-200">
                                <div
                                    class="absolute -left-[17px] top-0 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center font-bold text-sm">
                                    <?= $day['ngay_thu'] ?>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-3">
                                    <?= $day['tieu_de'] ?>
                                </h3>
                                <ul class="space-y-3 text-gray-600 text-sm">
                                    <?php 
                                                // Giải mã JSON thành mảng PHP
                                                $activities = json_decode($day['danh_sach_hoat_dong'], true);
                                                if(is_array($activities)):
                                                    foreach($activities as $act):
                                                        // Tách giờ và nội dung nếu chuỗi có dạng "05:00 Nội dung" (tuỳ chọn, ở đây in thẳng ra)
                                            ?>
                                    <li class="flex gap-3">
                                        <i data-lucide="circle-dot" class="w-4 h-4 text-primary mt-0.5 shrink-0"></i>
                                        <span><?= $act ?></span>
                                    </li>
                                    <?php 
                                                    endforeach;
                                                endif; 
                                            ?>
                                </ul>
                            </div>
                            <?php endforeach; ?>


                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="check-circle" class="text-green-600 w-5 h-5"></i>
                                Giá tour bao gồm
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <?php foreach($included as $inc): ?>
                                <li class="flex gap-2">
                                    <i data-lucide="check" class="w-4 h-4 text-green-600 shrink-0"></i>
                                    <?= $inc['noi_dung'] ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <i data-lucide="x-circle" class="text-red-600 w-5 h-5"></i>
                                Không bao gồm
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <?php foreach($excluded as $ex):?>

                                <li class="flex gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-red-600 shrink-0"></i>
                                    <?= $ex['noi_dung'] ?>
                                </li>
                                <?php endforeach; ?>

                            </ul>
                        </div>
                    </div>

                    <div class="bg-orange-50 rounded-xl p-6 border border-orange-100">
                        <h3 class="font-bold text-orange-800 mb-2 flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i> Lưu ý quan
                            trọng
                        </h3>
                        <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                            <li>Mang theo CMND/Passport còn hạn sử dụng.</li>
                            <li>
                                Trẻ em dưới 5 tuổi miễn phí (không tính suất ăn, giường
                                riêng).
                            </li>
                            <li>Giá tour có thể thay đổi vào các dịp Lễ, Tết.</li>
                            <li>
                                <?= $tour_detail['chinh_sach_huy'] ?>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">
                                Đánh giá từ khách hàng
                            </h2>
                            <div class="flex items-center gap-1">
                                <i data-lucide="star" class="w-5 h-5 fill-yellow-400 text-yellow-400"></i><span
                                    class="font-bold">4.8</span>
                                <span class="text-gray-500 font-normal">(152)</span>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div class="border-b border-gray-100 pb-4">
                                <div class="flex justify-between mb-2">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                            A
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Nguyễn Văn A</p>
                                            <div class="flex gap-0.5">
                                                <i data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">15/11/2025</span>
                                </div>
                                <p class="text-sm text-gray-600">
                                    Tour rất tuyệt vời, nhiệt tình, lịch trình hợp lý. Bà Nà và
                                    Hội An đẹp.
                                </p>
                            </div>
                            <div class="border-b border-gray-100 pb-4">
                                <div class="flex justify-between mb-2">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                            B
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Trần Thị B</p>
                                            <div class="flex gap-0.5">
                                                <i data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i><i
                                                    data-lucide="star"
                                                    class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">10/11/2025</span>
                                </div>
                                <p class="text-sm text-gray-600">
                                    Chuyến đi đáng nhớ, khách sạn sạch sẽ, ăn uống ngon. Rất
                                    đáng tiền.
                                </p>
                            </div>
                        </div>
                        <button
                            class="w-full mt-4 py-2 border border-primary text-primary rounded-lg font-medium hover:bg-blue-50 transition">
                            Xem tất cả đánh giá
                        </button>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">
                            Tours liên quan
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div
                                class="flex gap-4 border border-gray-100 rounded-lg p-3 hover:shadow-md transition cursor-pointer">
                                <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e"
                                    class="w-24 h-24 object-cover rounded-lg" />
                                <div>
                                    <h4 class="font-medium text-gray-900 line-clamp-2 text-sm">
                                        Tour Phú Quốc Nghỉ Dưỡng
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i data-lucide="map-pin" class="w-3 h-3 inline"></i> Phú
                                        Quốc
                                    </p>
                                    <p class="text-accent font-bold mt-2 text-sm">6.999.000đ</p>
                                </div>
                            </div>
                            <div
                                class="flex gap-4 border border-gray-100 rounded-lg p-3 hover:shadow-md transition cursor-pointer">
                                <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289"
                                    class="w-24 h-24 object-cover rounded-lg" />
                                <div>
                                    <h4 class="font-medium text-gray-900 line-clamp-2 text-sm">
                                        Tour Hà Giang Mùa Hoa
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i data-lucide="map-pin" class="w-3 h-3 inline"></i> Hà
                                        Giang
                                    </p>
                                    <p class="text-accent font-bold mt-2 text-sm">3.999.000đ</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 sticky top-24">
                        <div class="mb-6 pb-6 border-b border-gray-100">
                            <p class="text-sm text-gray-500 mb-1">Giá tour trọn gói</p>
                            <div class="flex items-baseline gap-1">
                                <span
                                    class="text-3xl font-bold text-accent"><?= number_format($tour_detail['gia_nguoi_lon'],0,',','.') ?></span>
                                <span class="text-xs text-gray-500">/ người lớn</span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                                </div>

                                <input id="booking-date" type="text" 
                                    onfocus="this.type='date'; this.min='<?php echo date('Y-m-d', strtotime('+4 days')); ?>';"
                                    onblur="if(!this.value) this.type='text';"
                                    placeholder="Ngày khởi hành"
                                    class="search-input w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Người lớn (≥12
                                    tuổi)</label>
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden h-10">
                                    <button onclick="updateCount('adults', -1)"
                                        class="w-10 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 border-r border-gray-300 transition">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <input type="text" id="adults-count" value="1" readonly
                                        class="flex-1 text-center font-medium outline-none h-full" />
                                    <button onclick="updateCount('adults', 1)"
                                        class="w-10 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 border-l border-gray-300 transition">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label
                                    class="flex justify-between items-center text-sm font-medium text-gray-700 mb-1.5">
                                    <span>Trẻ em (5-11 tuổi)</span>
                                    <span class="text-xs text-gray-500 font-normal">50% giá</span>
                                </label>
                                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden h-10">
                                    <button onclick="updateCount('children', -1)"
                                        class="w-10 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 border-r border-gray-300 transition">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <input type="text" id="children-count" value="0" readonly
                                        class="flex-1 text-center font-medium outline-none h-full" />
                                    <button onclick="updateCount('children', 1)"
                                        class="w-10 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 border-l border-gray-300 transition">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-4 mt-4 border border-gray-100">
                                <div class="flex justify-between items-center mb-2 text-sm text-gray-600">
                                    <span id="adults-summary">Người lớn (1)</span>
                                    <span id="adults-price"
                                        class="font-medium"><?= $tour_detail['gia_nguoi_lon'] ?></span>
                                </div>
                                <div class="flex justify-between items-center mb-3 text-sm text-gray-600 hidden"
                                    id="children-row">
                                    <span id="children-summary">Trẻ em (0)</span>
                                    <span id="children-price"
                                        class="font-medium"><?= $tour_detail['gia_tre_em'] ?></span>
                                </div>
                                <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                                    <span class="font-bold text-gray-900">Tổng cộng</span>
                                    <span id="total-price" class="font-bold text-xl text-accent">4.999.000đ</span>
                                </div>
                            </div>

                            <button onclick="openBookingModal()"
                                class="w-full py-3.5 bg-accent text-white rounded-xl font-bold shadow-lg shadow-orange-100 hover:bg-[#e68a2e] transition-all transform hover:translate-y-[-1px]">
                                Đặt tour ngay
                            </button>
                        </div>

                        <div class="relative my-6 text-center">
                            <span class="bg-white px-3 text-sm text-gray-400 relative z-10">hoặc liên hệ</span>
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-200"></div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <a href="tel:1900xxxx"
                                class="flex items-center justify-center gap-2 w-full py-2.5 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition-all font-medium">
                                <i data-lucide="phone" class="w-4 h-4"></i> Gọi tư vấn: 1900
                                XXXX
                            </a>
                            <a href="mailto:hotro@apex.vn"
                                class="flex items-center justify-center gap-2 w-full py-2.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                                <i data-lucide="mail" class="w-4 h-4"></i> Gửi email yêu cầu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="booking-modal" class="modal fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeBookingModal()"></div>
        <div
            class="modal-content bg-white w-full max-w-lg rounded-xl shadow-2xl relative z-10 overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b flex justify-between items-center bg-white sticky top-0 z-20">
                <h3 class="text-lg font-bold text-gray-900">Đặt tour</h3>
                <button onclick="closeBookingModal()" class="text-gray-500 hover:text-gray-700 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                <div class="bg-gray-50 p-4 rounded-lg mb-6 border border-gray-100">
                    <h4 class="font-bold text-gray-800 mb-2">Thông tin tour</h4>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Tên tour:</span>
                        <span class="font-medium text-right text-gray-900"><?= $tour_detail['ten_tour'] ?></span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Ngày đi:</span>
                        <span class="font-medium text-right text-gray-900" id="modal-date">...</span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Số người:</span>
                        <span class="font-medium text-right text-gray-900" id="modal-guests">...</span>
                    </div>
                    <div class="border-t border-gray-200 mt-2 pt-2 flex justify-between">
                        <span class="font-bold text-gray-900">Tổng tiền:</span>
                        <span class="font-bold text-accent text-lg" id="modal-total">...</span>
                    </div>
                </div>

                <form id="confirm-form" action="index.php?act=book-tour" method="post" class="space-y-4">
                    <h4 class="font-bold text-gray-800">Thông tin liên hệ</h4>

                    <input type="hidden" name="id_tour" value="<?= $tour_detail['id'] ?>">
                    <input type="hidden" name="ngay_khoi_hanh" id="hidden_ngay_khoi_hanh">
                    <input type="hidden" name="so_nguoi_lon" id="hidden_so_nguoi_lon">
                    <input type="hidden" name="so_tre_em" id="hidden_so_tre_em">
                    <input type="hidden" name="tong_tien" id="hidden_tong_tien">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên <span
                                class="text-red-500">*</span></label>
                        <input type="text" required placeholder="Nhập họ và tên đầy đủ" name="ho_ten"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span
                                class="text-red-500">*</span></label>
                        <input type="email" required placeholder="example@email.com" name="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại <span
                                class="text-red-500">*</span></label>
                        <input type="tel" required placeholder="0123456789" name="so_dien_thoai"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ <span
                                class="text-red-500">*</span></label>
                        <input type="text" required placeholder="Số nhà, đường, quận/huyện, tỉnh/thành phố"
                            name="dia_chi"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
                        <textarea rows="3" placeholder="Yêu cầu đặc biệt, chế độ ăn, vấn đề sức khỏe..." name="ghi_chu"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition resize-none"></textarea>
                    </div>

                    <div class="bg-blue-50 p-3 rounded-lg flex items-start gap-2 mt-2">
                        <input type="checkbox" id="terms" required
                            class="mt-1 w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary" />
                        <label for="terms" class="text-sm text-gray-600">Tôi đã đọc và đồng ý với
                            <a href="#" class="text-primary hover:underline">điều khoản và điều kiện</a>
                            của công ty</label>
                    </div>

                    <div class="p-6 border-t bg-gray-50 flex gap-3">
                        <button onclick="closeBookingModal()"
                            class="flex-1 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium transition">
                            Hủy
                        </button>
                        <button type="submit" name="btn_dat_tour" value="1"
                            class="flex-1 py-2.5 bg-accent text-white rounded-lg hover:bg-[#e68a2e] font-bold shadow-md transition">
                            Xác nhận đặt tour
                        </button>
                    </div>
                </form>
            </div>


        </div>
    </div>

    <footer class="bg-gray-900 text-gray-300 py-12 mt-auto border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>© 2025 apexdesign.id.vn. Tất cả các quyền được bảo lưu.</p>
        </div>
    </footer>

    <script>
    lucide.createIcons();


    const galleryImages = [
        "<?= $tour_detail['anh_dai_dien'] ?>", // Ảnh đại diện là ảnh đầu tiên
        <?php 
            if(isset($gallery) && is_array($gallery)){
                foreach($gallery as $img) {
                    echo '"' . $img['duong_dan_anh'] . '",';
                }
            }
        ?>
    ];

    let currentImgIdx = 0;

    function renderThumbs() {
        const container = document.getElementById("gallery-thumbs");
        if (galleryImages.length > 0) {
            container.innerHTML = galleryImages
                .map(
                    (src, index) => `
                    <img 
                        onclick="setMainImage(${index})" 
                        src="${src}" 
                        class="w-24 h-20 object-cover rounded-lg cursor-pointer border-2 transition-all ${
                          index === currentImgIdx
                            ? "border-primary opacity-100"
                            : "border-transparent opacity-70 hover:opacity-100"
                        }"
                    />
                `
                )
                .join("");
        }
    }

    function setMainImage(index) {
        currentImgIdx = index;
        const mainImg = document.getElementById("main-image");
        // Hiệu ứng fade nhẹ khi chuyển ảnh
        mainImg.style.opacity = 0;
        setTimeout(() => {
            mainImg.src = galleryImages[index];
            mainImg.style.opacity = 1;
        }, 150);
        renderThumbs();
    }

    function nextImage() {
        if (galleryImages.length > 0)
            setMainImage((currentImgIdx + 1) % galleryImages.length);
    }

    function prevImage() {
        if (galleryImages.length > 0)
            setMainImage(
                (currentImgIdx - 1 + galleryImages.length) % galleryImages.length
            );
    }


    //  TÍNH GIÁ (Dữ liệu từ PHP)

    const PRICE_ADULT = <?= isset($tour_detail['gia_nguoi_lon']) ? $tour_detail['gia_nguoi_lon'] : 0 ?>;
    const PRICE_CHILD = <?= isset($tour_detail['gia_tre_em']) ? $tour_detail['gia_tre_em'] : 0 ?>;

    function updateCount(type, change) {
        const input = document.getElementById(`${type}-count`);
        let val = parseInt(input.value) + change;

        // Validate: Người lớn tối thiểu 1, Trẻ em tối thiểu 0
        if (type === "adults" && val < 1) val = 1;
        if (type === "children" && val < 0) val = 0;

        input.value = val;
        calculateTotal();
    }

    function calculateTotal() {
        const adults = parseInt(document.getElementById("adults-count").value);
        const children = parseInt(document.getElementById("children-count").value);

        const totalA = adults * PRICE_ADULT;
        const totalC = children * PRICE_CHILD;
        const grandTotal = totalA + totalC;


        document.getElementById("adults-summary").innerText = `Người lớn (${adults})`;
        document.getElementById("adults-price").innerText = totalA.toLocaleString("vi-VN") + "đ";

        const childRow = document.getElementById("children-row");
        if (children > 0) {
            childRow.classList.remove("hidden");
            document.getElementById("children-summary").innerText = `Trẻ em (${children})`;
            document.getElementById("children-price").innerText = totalC.toLocaleString("vi-VN") + "đ";
        } else {
            childRow.classList.add("hidden");
        }

        document.getElementById("total-price").innerText = grandTotal.toLocaleString("vi-VN") + "đ";
    }


    // MODAL & BOOKING (ĐÃ CẬP NHẬT)

    const isLoggedIn = <?= (isset($_SESSION['id']) && $_SESSION['id'] > 0) ? 'true' : 'false' ?>;

    function openBookingModal() {
        if (!isLoggedIn) {
            const confirmLogin = confirm("Bạn cần đăng nhập để đặt tour. Bạn có muốn đăng nhập ngay không?");
            if (confirmLogin) {

                const currentUrl = encodeURIComponent(window.location.href);


                window.location.href = `admin/login.php?redirect=${currentUrl}`;
            }
            return;
        }
        const dateInput = document.getElementById("booking-date");
        const dateValue = dateInput.value;


        if (!dateValue) {
            alert("Vui lòng chọn ngày khởi hành trước!");
            dateInput.focus();
            return;
        }


        const adults = parseInt(document.getElementById("adults-count").value);
        const children = parseInt(document.getElementById("children-count").value);


        const totalRaw = (adults * PRICE_ADULT) + (children * PRICE_CHILD);

        // Format tiền để hiển thị (Text)
        const totalFormatted = totalRaw.toLocaleString("vi-VN") + "đ";

        // 3. Cập nhật Giao diện hiển thị (Cho khách xem)
        document.getElementById("modal-date").innerText = dateValue.split("-").reverse().join("/");
        document.getElementById("modal-guests").innerText = `${adults} người lớn` + (children > 0 ?
            `, ${children} trẻ em` : "");
        document.getElementById("modal-total").innerText = totalFormatted;

        // 4. QUAN TRỌNG: Cập nhật giá trị vào INPUT HIDDEN (Để gửi đi)
        document.getElementById("hidden_ngay_khoi_hanh").value = dateValue;
        document.getElementById("hidden_so_nguoi_lon").value = adults;
        document.getElementById("hidden_so_tre_em").value = children;
        document.getElementById("hidden_tong_tien").value = totalRaw;

        // Hiển thị modal
        document.getElementById("booking-modal").classList.add("active");
    }

    function closeBookingModal() {
        document.getElementById("booking-modal").classList.remove("active");
    }


    renderThumbs();
    calculateTotal();



    document.addEventListener("DOMContentLoaded", () => {

        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');


        const minDate = `${yyyy}-${mm}-${dd}`;


        const dateInput = document.getElementById('booking-date');
        if (dateInput) {
            dateInput.setAttribute('min', minDate);


            dateInput.addEventListener('change', function() {
                if (this.value && this.value < minDate) {
                    alert("Ngày khởi hành không thể chọn trong quá khứ!");
                    this.value = minDate;
                }
            });
        }
    });
    </script>
</body>

</html>