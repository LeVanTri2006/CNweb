<?php
function upload_and_optimize_image($file, $target_dir, $old_image = null) {
    // 1. Kiểm tra nếu không có file upload
    if (!isset($file['name']) || $file['error'] != 0) {
        return $old_image; // Giữ nguyên ảnh cũ
    }

    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // 2. Chỉ cho phép các định dạng ảnh phổ biến
    $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($imageFileType, $allowed_types)) {
        return $old_image;
    }

    // 3. Tạo tên file mới (tránh trùng lặp và dùng đuôi .webp)
    $new_filename = uniqid() . '.webp';
    $target_path = $target_dir . $new_filename;

    // 4. Xử lý nén và convert ảnh
    // Load ảnh từ bộ nhớ tạm
    $source_image = null;
    if ($imageFileType == 'jpg' || $imageFileType == 'jpeg') {
        $source_image = imagecreatefromjpeg($file['tmp_name']);
    } elseif ($imageFileType == 'png') {
        $source_image = imagecreatefrompng($file['tmp_name']);
        // Xử lý trong suốt cho PNG
        imagepalettetotruecolor($source_image);
        imagealphablending($source_image, true);
        imagesavealpha($source_image, true);
    } elseif ($imageFileType == 'webp') {
        $source_image = imagecreatefromwebp($file['tmp_name']);
    }

    if ($source_image) {
        // --- A. RESIZE ẢNH (Nếu quá lớn) ---
        $width = imagesx($source_image);
        $height = imagesy($source_image);
        $max_width = 1200; // Chỉ lưu tối đa 1200px chiều ngang

        if ($width > $max_width) {
            $new_width = $max_width;
            $new_height = floor($height * ($max_width / $width));
            
            $temp_image = imagecreatetruecolor($new_width, $new_height);
            
            // Giữ trong suốt khi resize (cho PNG/WebP)
            imagealphablending($temp_image, false);
            imagesavealpha($temp_image, true);
            
            imagecopyresampled($temp_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            $source_image = $temp_image;
        }

        // --- B. LƯU ẢNH DẠNG WEBP (Chất lượng 80%) ---
        // Hàm imagewebp tự động nén rất tốt
        imagewebp($source_image, $target_path, 100);
        
        // Giải phóng bộ nhớ
        imagedestroy($source_image);

        // --- C. XÓA ẢNH CŨ (Nếu đang update) ---
        if ($old_image && file_exists($target_dir . $old_image)) {
            unlink($target_dir . $old_image);
        }

        return $new_filename;
    }

    return $old_image; // Trả về ảnh cũ nếu lỗi
}
?>