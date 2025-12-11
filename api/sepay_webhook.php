<?php
// CNweb/api/sepay_webhook.php

// 1. Load cấu hình và database
require_once '../config_sepay.php';
include "../model/connectdb.php";
include "../model/tours.php"; // Chứa hàm get_booking_by_id và update_payment_status

try {
    // 2. Nhận dữ liệu JSON từ SePay gửi qua
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data);

    // Kiểm tra nếu không có dữ liệu
    if (!$data) {
        http_response_code(400);
        die(json_encode(['success' => false, 'message' => 'No data received']));
    }

    // 3. Lấy thông tin quan trọng
    // SePay gửi về: gateway, transactionDate, accountNumber, subAccount, transferAmount, transferType, content, code...
    $content = isset($data->content) ? $data->content : ''; 
    $amount_paid = isset($data->transferAmount) ? $data->transferAmount : 0;
    
    // 4. Phân tích nội dung để lấy ID đơn hàng
    // Ví dụ nội dung CK: "DH15" hoặc "thanh toan DH 15" -> Lấy số 15
    preg_match('/DH(\d+)/i', $content, $matches);

    if (isset($matches[1])) {
        $booking_id = $matches[1];

        // 5. Kiểm tra đơn hàng trong Database
        $booking = get_booking_by_id($booking_id);

        if ($booking) {
            // Kiểm tra số tiền: Khách phải chuyển >= số tiền đơn hàng
            if ($amount_paid >= $booking['tong_tien']) {
                
                // 6. Cập nhật trạng thái thanh toán = 1 (Đã thanh toán)
                update_payment_status($booking_id, 1);
                
                echo json_encode([
                    'success' => true, 
                    'message' => "Thanh toan thanh cong don hang #$booking_id"
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'So tien chuyen khoan chua du'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Khong tim thay don hang trong DB'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Khong tim thay ma don hang (DH...) trong noi dung CK'
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>