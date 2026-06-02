<div class="container mx-auto px-4 py-12 min-h-screen">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Đơn Hàng Của Tôi</h1>

    <?php if (empty($my_orders)): ?>
    <div class="text-center py-10 bg-gray-50 rounded-lg">
        <p class="text-xl text-gray-500 mb-4">Bạn chưa đặt tour nào.</p>
        <a href="index.php?act=tours" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Khám phá Tour
            ngay</a>
    </div>
    <?php else: ?>
    <!-- Giao diện Mobile (Dạng Card) -->
    <div class="block md:hidden space-y-4">
        <?php foreach ($my_orders as $order): ?>
        <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
            <div class="flex justify-between items-center border-b pb-3 mb-3">
                <span class="font-semibold text-gray-500">Mã đơn:</span>
                <span class="text-blue-600 font-bold">#<?php echo $order['id']; ?></span>
            </div>

            <div class="flex flex-col gap-2 border-b pb-3 mb-3">
                <span class="font-semibold text-gray-500">Tour:</span>
                <div class="flex items-center gap-3 mt-1">
                    <img src="<?php echo $order['image']; ?>" class="w-12 h-12 object-cover rounded shadow-sm"
                        onerror="this.src='https://placehold.co/50x50?text=No+Img'">
                    <span
                        class="font-medium text-gray-800 leading-tight"><?php echo htmlspecialchars($order['tour_name']); ?></span>
                </div>
            </div>

            <div class="flex justify-between items-center border-b pb-3 mb-3">
                <span class="font-semibold text-gray-500">Ngày khởi hành:</span>
                <span class="font-medium"><?php echo date('d/m/Y', strtotime($order['ngay_khoi_hanh'])); ?></span>
            </div>

            <div class="flex justify-between items-center border-b pb-3 mb-3">
                <span class="font-semibold text-gray-500">Tổng tiền:</span>
                <span class="font-bold text-red-600"><?php echo number_format($order['tong_tien'], 0, ',', '.'); ?>
                    đ</span>
            </div>

            <div class="flex justify-between items-center pt-1">
                <span class="font-semibold text-gray-500">Trạng thái:</span>
                <div>
                    <?php 
                      
                        $tt_thanh_toan = isset($order['trang_thai_thanh_toan']) ? $order['trang_thai_thanh_toan'] : 0;
                        
                        $tt_don_hang = isset($order['trang_thai']) ? $order['trang_thai'] : 0;
                    ?>

                    <?php if ($tt_don_hang == 2): ?>
                    <span
                        class="bg-gray-200 text-gray-600 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Đã
                        hủy</span>

                    <?php elseif ($tt_don_hang == 1): ?>
                    <span
                        class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Đã
                        xác nhận</span>

                    <?php elseif ($tt_thanh_toan == 1): ?>
                    <span
                        class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Chờ
                        xác nhận</span>

                    <?php else: ?>
                    <a href="index.php?act=sepay_checkout&id=<?php echo $order['id']; ?>"
                        class="inline-block transition transform hover:scale-105" title="Click để thanh toán ngay">
                        <span
                            class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap hover:bg-red-200 cursor-pointer shadow-sm">Chờ
                            thanh toán</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>


    <div class="hidden md:block overflow-x-auto bg-white shadow-lg rounded-lg">
        <table class="w-full table-auto">
            <thead>
                <tr style="background-color: #2563eb; color: white;">
                    <th class="px-4 py-3 text-left">Mã đơn</th>
                    <th class="px-4 py-3 text-left">Tour</th>
                    <th class="px-4 py-3 text-center">Ngày khởi hành</th>
                    <th class="px-4 py-3 text-right">Tổng tiền</th>
                    <th class="px-4 py-3 text-center">Trạng thái</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php foreach ($my_orders as $order): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-4 font-bold">#<?php echo $order['id']; ?></td>
                    <td class="px-4 py-4 flex items-center gap-3">
                        <img src="<?php echo $order['image']; ?>" class="w-12 h-12 object-cover rounded"
                            onerror="this.src='https://placehold.co/50x50?text=No+Img'">
                        <span class="font-medium"><?php echo htmlspecialchars($order['tour_name']); ?></span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <?php echo date('d/m/Y', strtotime($order['ngay_khoi_hanh'])); ?>
                    </td>
                    <td class="px-4 py-4 text-right font-bold text-red-600">
                        <?php echo number_format($order['tong_tien'], 0, ',', '.'); ?> đ
                    </td>

                    <td class="px-4 py-4 text-center">
                        <?php 
                            // Lấy dữ liệu an toàn
                            $tt_thanh_toan = isset($order['trang_thai_thanh_toan']) ? $order['trang_thai_thanh_toan'] : 0;
                            // Kiểm tra cột trạng thái đơn hàng (nếu chưa tạo cột thì mặc định là 0)
                            $tt_don_hang = isset($order['trang_thai']) ? $order['trang_thai'] : 0;
                        ?>

                        <?php if ($tt_don_hang == 2): ?>
                        <span
                            class="bg-gray-200 text-gray-600 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Đã
                            hủy</span>

                        <?php elseif ($tt_don_hang == 1): ?>
                        <span
                            class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Đã
                            xác nhận</span>

                        <?php elseif ($tt_thanh_toan == 1): ?>
                        <span
                            class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap">Chờ
                            xác nhận</span>

                        <?php else: ?>
                        <a href="index.php?act=sepay_checkout&id=<?php echo $order['id']; ?>" class="inline-block"
                            title="Click để thanh toán ngay">
                            <span
                                class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold whitespace-nowrap hover:bg-red-200 cursor-pointer">Chờ
                                thanh toán</span>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>