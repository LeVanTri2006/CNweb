<?php
// Nhúng kết nối DB
include "../../model/connectdb.php";

function cleanup_unused_images() {
    $conn = connectdb();
    $messages = [];
    $deleted_count = 0;
    $size_saved = 0;

    // 1. Lấy danh sách ảnh ĐANG DÙNG trong Database
    $used_images = [];

    // a. Lấy ảnh đại diện Tour
    $stmt = $conn->prepare("SELECT anh_dai_dien FROM bang_tour_du_lich WHERE anh_dai_dien IS NOT NULL AND anh_dai_dien != ''");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Database lưu dạng "uploads/ten_anh.jpg" -> Chỉ lấy "ten_anh.jpg"
        $used_images[] = basename($row['anh_dai_dien']);
    }

    // b. Lấy ảnh Gallery Tour
    $stmt = $conn->prepare("SELECT duong_dan_anh FROM bang_anh_tour");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $used_images[] = basename($row['duong_dan_anh']);
    }

    // c. Lấy ảnh User/Admin (Nếu có bảng user)
    // $stmt = $conn->prepare("SELECT avatar FROM bang_user WHERE avatar IS NOT NULL");
    // ... tương tự ...

    // Loại bỏ tên trùng lặp
    $used_images = array_unique($used_images);

    // 2. Quét tất cả file trong thư mục uploads
    $upload_dir = "../../uploads/";
    
    // Kiểm tra thư mục có tồn tại không
    if (!is_dir($upload_dir)) {
        return ["Lỗi: Thư mục uploads không tồn tại!"];
    }

    $all_files = scandir($upload_dir);
    
    // 3. So sánh và Xóa
    foreach ($all_files as $file) {
        // Bỏ qua thư mục hệ thống (. và ..) và file index.php/html nếu có
        if ($file == '.' || $file == '..' || $file == 'index.php') continue;

        // Nếu file trong thư mục KHÔNG nằm trong danh sách đang dùng
        if (!in_array($file, $used_images)) {
            $file_path = $upload_dir . $file;
            
            // Tính dung lượng để báo cáo
            $file_size = filesize($file_path);
            
            // Thực hiện XÓA
            if (unlink($file_path)) {
                $deleted_count++;
                $size_saved += $file_size;
                $messages[] = "Đã xóa: $file (" . round($file_size / 1024, 2) . " KB)";
            } else {
                $messages[] = "Lỗi: Không thể xóa $file";
            }
        }
    }

    // Tổng kết
    $messages[] = "-----------------------------------";
    $messages[] = "HOÀN TẤT: Đã xóa $deleted_count file rác.";
    $messages[] = "Giải phóng: " . round($size_saved / 1024 / 1024, 2) . " MB dung lượng.";

    return $messages;
}

// Chạy hàm và hiển thị kết quả
$logs = cleanup_unused_images();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Dọn dẹp file rác</title>
    <style>
    body {
        font-family: sans-serif;
        padding: 20px;
        line-height: 1.6;
    }

    .log-box {
        background: #f4f4f4;
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
        max-height: 500px;
        overflow-y: auto;
    }

    .success {
        color: green;
        font-weight: bold;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #0f4c81;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    <h1>Kết quả dọn dẹp hệ thống</h1>
    <div class="log-box">
        <?php foreach($logs as $log): ?>
        <div><?php echo $log; ?></div>
        <?php endforeach; ?>
    </div>
    <a href="../../index.php?act=admin-dashboard" class="btn">Quay lại Dashboard</a>


</body>

</html>