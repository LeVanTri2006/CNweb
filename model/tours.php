<?php
    // Hàm thêm điểm nổi bật
    function insert_highlight($id_tour, $noi_dung){
        $conn = connectdb();
        $sql = "INSERT INTO bang_diem_noi_bat (id_tour, noi_dung) VALUES ('$id_tour', '$noi_dung')";
        $conn->exec($sql);
    }
    
    // Hàm thêm dịch vụ (bao gồm/không bao gồm)
    function insert_service($id_tour, $noi_dung, $loai){ 
        $conn = connectdb();
        $sql = "INSERT INTO bang_dich_vu_tour (id_tour, noi_dung, loai_dich_vu) VALUES ('$id_tour', '$noi_dung', '$loai')";
        $conn->exec($sql);
    }

    // Hàm thêm ảnh gallery
    function insert_gallery_image($id_tour, $duong_dan){
        $conn = connectdb();
        $sql = "INSERT INTO bang_anh_tour (id_tour, duong_dan_anh) VALUES ('$id_tour', '$duong_dan')";
        $conn->exec($sql);
    }

    // Hàm thêm lịch trình
    function insert_itinerary($id_tour, $ngay, $tieu_de, $hoat_dong){
        $conn = connectdb();
        $hoat_dong_json = json_encode($hoat_dong, JSON_UNESCAPED_UNICODE); 
    
        $sql = "INSERT INTO bang_lich_trinh_tour (id_tour, ngay_thu, tieu_de, danh_sach_hoat_dong) VALUES (?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_tour, $ngay, $tieu_de, $hoat_dong_json]);
    }

    function insert_tours($ten_tour, $dia_diem,$thoi_gian,$gia_nguoi_lon,$gia_tre_em,$danh_muc,$anh_dai_dien,$danh_gia,$so_luot_danh_gia,$so_nguoi_toi_da,$mo_ta_chi_tiet,$diem_khoi_hanh,$diem_ket_thuc,$do_tuoi_toi_thieu,$chinh_sach_huy){
    $conn = connectdb();
    $gia_tre_em=$gia_nguoi_lon*0.5;
    $sql = "INSERT INTO bang_tour_du_lich (ten_tour, dia_diem,thoi_gian,gia_nguoi_lon,gia_tre_em,danh_muc,anh_dai_dien,danh_gia,so_luot_danh_gia,so_nguoi_toi_da,mo_ta_chi_tiet,diem_khoi_hanh,diem_ket_thuc,do_tuoi_toi_thieu,chinh_sach_huy) VALUES ('$ten_tour', '$dia_diem','$thoi_gian','$gia_nguoi_lon','$gia_tre_em','$danh_muc','$anh_dai_dien','$danh_gia','$so_luot_danh_gia','$so_nguoi_toi_da','$mo_ta_chi_tiet','$diem_khoi_hanh','$diem_ket_thuc','$do_tuoi_toi_thieu','$chinh_sach_huy')";
    $conn->exec($sql);
    return $conn->lastInsertId();
    }

    // Hàm lấy danh sách tất cả tour 
    function getall_tours($diem_den = "", $danh_muc = "", $muc_gia = 0, $sap_xep = ""){
        $conn = connectdb();
        $sql = "SELECT * FROM bang_tour_du_lich WHERE 1=1";
        
        if($diem_den != ""){
            $sql .= " AND (dia_diem LIKE :diem_den OR ten_tour LIKE :diem_den)";
        }
        if($danh_muc != ""){
            $sql .= " AND danh_muc = :danh_muc";
        }
        if($muc_gia > 0){
            $sql .= " AND gia_nguoi_lon <= :muc_gia";
        }
        
        if($sap_xep == "gia_thap"){
            $sql .= " ORDER BY gia_nguoi_lon ASC";
        } else if($sap_xep == "pho_bien"){
            $sql .= " ORDER BY so_luot_danh_gia DESC";
        } else {
            $sql .= " ORDER BY id DESC";
        }

        $stmt = $conn->prepare($sql);
        
        if($diem_den != ""){
            $stmt->bindValue(':diem_den', '%' . $diem_den . '%');
        }
        if($danh_muc != ""){
            $stmt->bindValue(':danh_muc', $danh_muc);
        }
        if($muc_gia > 0){
            $stmt->bindValue(':muc_gia', $muc_gia, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        return $stmt->fetchAll();
    }

   
    function delete_tour($id){
        $conn = connectdb();
        $sql = "DELETE FROM bang_tour_du_lich WHERE id=$id";
        $conn->exec($sql);
    }

    function getonetour($id){
        $conn=connectdb();
        $stmt = $conn->prepare("SELECT * FROM bang_tour_du_lich WHERE id=$id");
        $stmt->execute();
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kqone=$stmt->fetchAll();
        return $kqone[0];
    }
    
    
    // Hàm cập nhật tour
    function update_tour($id, $ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy){
        $conn = connectdb();
        
        if($anh_dai_dien != ""){
            $sql = "UPDATE bang_tour_du_lich SET 
                    ten_tour='$ten_tour', dia_diem='$dia_diem', thoi_gian='$thoi_gian', 
                    gia_nguoi_lon='$gia_nguoi_lon', gia_tre_em='$gia_tre_em', danh_muc='$danh_muc', 
                    anh_dai_dien='$anh_dai_dien', danh_gia='$danh_gia', so_luot_danh_gia='$so_luot_danh_gia', 
                    so_nguoi_toi_da='$so_nguoi_toi_da', mo_ta_chi_tiet='$mo_ta_chi_tiet', 
                    diem_khoi_hanh='$diem_khoi_hanh', diem_ket_thuc='$diem_ket_thuc', 
                    do_tuoi_toi_thieu='$do_tuoi_toi_thieu', chinh_sach_huy='$chinh_sach_huy' 
                    WHERE id=".$id;
        } else {
            $sql = "UPDATE bang_tour_du_lich SET 
                    ten_tour='$ten_tour', dia_diem='$dia_diem', thoi_gian='$thoi_gian', 
                    gia_nguoi_lon='$gia_nguoi_lon', gia_tre_em='$gia_tre_em', danh_muc='$danh_muc', 
                    danh_gia='$danh_gia', so_luot_danh_gia='$so_luot_danh_gia', 
                    so_nguoi_toi_da='$so_nguoi_toi_da', mo_ta_chi_tiet='$mo_ta_chi_tiet', 
                    diem_khoi_hanh='$diem_khoi_hanh', diem_ket_thuc='$diem_ket_thuc', 
                    do_tuoi_toi_thieu='$do_tuoi_toi_thieu', chinh_sach_huy='$chinh_sach_huy' 
                    WHERE id=".$id;
        }
        $conn->exec($sql);
    }

    // Các hàm xóa dữ liệu cũ bảng phụ (để insert lại cái mới khi update)
    function clear_tour_details($id){
        $conn = connectdb();
        $conn->exec("DELETE FROM bang_diem_noi_bat WHERE id_tour=".$id);
        $conn->exec("DELETE FROM bang_dich_vu_tour WHERE id_tour=".$id);
        $conn->exec("DELETE FROM bang_lich_trinh_tour WHERE id_tour=".$id);
        // Không xóa Gallery nếu không upload ảnh mới (xử lý logic ở controller)
    }

    // Lấy danh sách điểm nổi bật theo ID tour
    function get_tour_highlights($id_tour){
        $conn = connectdb();
        $sql = "SELECT * FROM bang_diem_noi_bat WHERE id_tour = $id_tour";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách dịch vụ (bao gồm/không bao gồm)
    function get_tour_services($id_tour, $loai){
        $conn = connectdb();
        $sql = "SELECT * FROM bang_dich_vu_tour WHERE id_tour = $id_tour AND loai_dich_vu = '$loai'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách ảnh gallery
    function get_tour_gallery($id_tour){
        $conn = connectdb();
        $sql = "SELECT * FROM bang_anh_tour WHERE id_tour = $id_tour";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách lịch trình
    function get_tour_itinerary($id_tour){
        $conn = connectdb();
        $sql = "SELECT * FROM bang_lich_trinh_tour WHERE id_tour = $id_tour ORDER BY ngay_thu ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function insert_booking($id_user,$id_tour, $ho_ten, $email, $so_dien_thoai, $dia_chi, $ngay_di, $so_nguoi_lon, $so_tre_em, $tong_tien, $ghi_chu){
    $conn = connectdb();
    $sql = "INSERT INTO bang_dat_tour(id_user,id_tour, ho_ten, email, so_dien_thoai, dia_chi, ngay_khoi_hanh, so_nguoi_lon, so_tre_em, tong_tien, ghi_chu) 
            VALUES ('$id_user','$id_tour', '$ho_ten', '$email', '$so_dien_thoai', '$dia_chi', '$ngay_di', '$so_nguoi_lon', '$so_tre_em', '$tong_tien', '$ghi_chu')";
    $conn->exec($sql);
    return $conn->lastInsertId();
    }

    // 1. Hàm lấy 1 booking
    function get_booking_by_id($id){
        $conn = connectdb();
        $stmt = $conn->prepare("SELECT * FROM bang_dat_tour WHERE id = $id");
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $result = $stmt->fetchAll();
        return isset($result[0]) ? $result[0] : null;
    }

    // 2. Hàm update trạng thái
    function update_payment_status($id, $status){
        $conn = connectdb();
        $sql = "UPDATE bang_dat_tour SET trang_thai_thanh_toan = '$status' WHERE id = '$id'";
        $conn->exec($sql);
    }

    
    //trang_thai_don_hang
    function update_order_status($id, $status){
        $conn = connectdb();
        $sql = "UPDATE bang_dat_tour SET trang_thai = '$status' WHERE id = '$id'";
        $conn->exec($sql);
    }

    // Lấy toàn bộ danh sách booking (kèm tên tour)
    function get_all_bookings_admin(){
        $conn = connectdb();
        $sql = "SELECT b.*, t.ten_tour 
                FROM bang_dat_tour b 
                LEFT JOIN bang_tour_du_lich t ON b.id_tour = t.id 
                ORDER BY b.id DESC"; 
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách các tour hot nhất (dành cho trang chủ)
    function get_hot_tours($limit = 4) {
        $conn = connectdb();
        $sql = "SELECT * FROM bang_tour_du_lich ORDER BY so_luot_danh_gia DESC, danh_gia DESC LIMIT " . (int)$limit;
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

?>