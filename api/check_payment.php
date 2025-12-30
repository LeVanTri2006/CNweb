<?php
// --- ĐOẠN CODE TEST GIẢ LẬP (Xóa đi khi chạy thật) ---

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['status' => 'success', 'message' => 'Test mode']);
exit();

// ----------------------------------------------------
// 1. Cấu hình Header trả về JSON
header('Content-Type: application/json; charset=utf-8');

// 2. Nhúng các file model cần thiết
// Lưu ý: Đường dẫn tương đối từ thư mục api/ ra ngoài
require_once '../model/connectdb.php';
require_once '../model/tours.php';

// 3. Kiểm tra tham số đầu vào
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $booking_id = $_GET['id'];

    // 4. Lấy thông tin đơn hàng từ DB
    // Hàm này đã có sẵn trong model/tours.php của bạn
    $booking = get_booking_by_id($booking_id);

    if ($booking) {
        // Kiểm tra cột trạng thái thanh toán (Giả sử 1 là đã thanh toán, 0 là chưa)
        // Trong webhook bạn đã set update_payment_status($booking_id, 1)
        if ($booking['trang_thai_thanh_toan'] == 1) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Đã thanh toán thành công'
            ]);
        } else {
            echo json_encode([
                'status' => 'pending',
                'message' => 'Đang chờ thanh toán'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Không tìm thấy đơn hàng'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Thiếu ID đơn hàng'
    ]);
}
?>