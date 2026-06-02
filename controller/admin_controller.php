<?php

if (!isset($act)) {
    $act = 'admin-dashboard';
}
    switch ($act) {
        case 'admin-dashboard':
            $adminFile="view/admin/admin-dashboard.php";
            break;
        case 'admin-tours':
    if((isset($_POST['them_tour']))&&($_POST['them_tour'])){
        // 1. Lấy dữ liệu từ Form
        $ten_tour = $_POST['ten_tour'];
        $dia_diem = $_POST['dia_diem'];
        $thoi_gian = $_POST['thoi_gian'];
        $gia_nguoi_lon = $_POST['gia'];
        $gia_tre_em = 0;
        $danh_muc = $_POST['danh_muc'];
        $danh_gia = $_POST['danh_gia'];
        $so_luot_danh_gia = $_POST['so_luot_danh_gia'];
        $so_nguoi_toi_da = $_POST['so_nguoi_toi_da'];
        $mo_ta_chi_tiet = $_POST['mo_ta_chi_tiet'];
        $diem_khoi_hanh = $_POST['diem_khoi_hanh'];
        $diem_ket_thuc = $_POST['diem_ket_thuc'];
        $do_tuoi_toi_thieu = $_POST['do_tuoi_toi_thieu'];
        $chinh_sach_huy = $_POST['chinh_sach_huy'];

        
        $ten_anh_moi = upload_and_optimize_image($_FILES['anh_dai_dien'], "uploads/", null);
        
        if ($ten_anh_moi) {
            
            $anh_dai_dien = "uploads/" . $ten_anh_moi;
        } else {
            $anh_dai_dien = ""; 
        }

        
        $id_tour_moi = insert_tours($ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy);

        if($id_tour_moi){
            

            // A. Điểm nổi bật
            if(isset($_POST['diem_noi_bat'])){
                foreach($_POST['diem_noi_bat'] as $item){
                    if(!empty($item)) insert_highlight($id_tour_moi, $item);
                }
            }

            // B. Dịch vụ Bao gồm
            if(isset($_POST['bao_gom'])){
                foreach($_POST['bao_gom'] as $item){
                    if(!empty($item)) insert_service($id_tour_moi, $item, 'bao_gom');
                }
            }

            // C. Dịch vụ Không bao gồm
            if(isset($_POST['khong_bao_gom'])){
                foreach($_POST['khong_bao_gom'] as $item){
                    if(!empty($item)) insert_service($id_tour_moi, $item, 'khong_bao_gom');
                }
            }

            // D. Lịch trình
            if(isset($_POST['lich_trinh'])){
                foreach($_POST['lich_trinh'] as $index => $day){
                    $ngay_thu = $index + 1;
                    $tieu_de = $day['tieu_de'];
                    $hoat_dong = isset($day['hoat_dong']) ? $day['hoat_dong'] : [];
                    
                    if(!empty($tieu_de)){
                        insert_itinerary($id_tour_moi, $ngay_thu, $tieu_de, $hoat_dong);
                    }
                }
            }

            // E. Xử lý Gallery 
            if(isset($_FILES['gallery'])){
                $files = $_FILES['gallery'];
                $count = count($files['name']);
                for($i=0; $i<$count; $i++){
                    if($files['name'][$i] != ""){
                        // Tạo mảng file giả lập để gửi vào hàm optimize
                        $file_item = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];

                       
                        $ten_anh_gallery = upload_and_optimize_image($file_item, "uploads/", null);
                        
                        if($ten_anh_gallery){
                            insert_gallery_image($id_tour_moi, "uploads/" . $ten_anh_gallery);
                        }
                    }
                }
            } 
        }
        
        header("Location: index.php?act=admin-tours");
        exit();
    }
    
            $getall = getall_tours();
            $adminFile = "view/admin/admin-tours.php";
            break;
        case 'admin-del_tour':
   if((isset($_GET['id'])) && ($_GET['id'] > 0)){
       try {
           delete_tour($_GET['id']);
       } catch (PDOException $e) {
          
           if ($e->getCode() == '23000') {
               echo "<script>
                   alert('Không thể xóa Tour này vì đang có Khách đặt (Booking) hoặc dữ liệu liên quan!\\nHãy xóa Booking trước hoặc chỉ Ẩn tour đi.');
                   window.location.href='index.php?act=admin-tours';
               </script>";
               exit();
           } else {
               
               echo "Lỗi: " . $e->getMessage();
               exit();
           }
       }
   }
   header('location:index.php?act=admin-tours');
   exit();
   break;
        case 'admin-edit_tour':
            if((isset($_POST['edit_tour']))&&($_POST['edit_tour'])){
                // 1. Lấy dữ liệu cơ bản từ form
                $id = $_POST['id'];
                $ten_tour = $_POST['ten_tour'];
                $dia_diem = $_POST['dia_diem'];
                $thoi_gian = $_POST['thoi_gian'];
                $gia_nguoi_lon = $_POST['gia'];
                $gia_tre_em = $gia_nguoi_lon * 0.5;
                $danh_muc = $_POST['danh_muc'];
                $danh_gia = $_POST['danh_gia'];
                $so_luot_danh_gia = $_POST['so_luot_danh_gia'];
                $so_nguoi_toi_da = $_POST['so_nguoi_toi_da'];
                $mo_ta_chi_tiet = $_POST['mo_ta_chi_tiet'];
                $diem_khoi_hanh = $_POST['diem_khoi_hanh'];
                $diem_ket_thuc = $_POST['diem_ket_thuc'];
                $do_tuoi_toi_thieu = $_POST['do_tuoi_toi_thieu'];
                $chinh_sach_huy = $_POST['chinh_sach_huy'];

                
                $anh_cu_full = isset($_POST['anh_dai_dien_cu']) ? $_POST['anh_dai_dien_cu'] : "";
                
                
                $anh_cu_filename = str_replace("uploads/", "", $anh_cu_full);

                
                $ten_anh_moi = upload_and_optimize_image($_FILES['anh_dai_dien'], "uploads/", $anh_cu_filename);

                if ($ten_anh_moi) {
                    $anh_dai_dien = "uploads/" . $ten_anh_moi;
                } else {
                    $anh_dai_dien = ""; 
                }

                
                update_tour($id, $ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy);
                
                
                clear_tour_details($id); 
                
                // A. Điểm nổi bật
                if(isset($_POST['diem_noi_bat'])){
                    foreach($_POST['diem_noi_bat'] as $item){
                        if(!empty($item)) insert_highlight($id, $item);
                    }
                }

                // B. Dịch vụ
                if(isset($_POST['bao_gom'])){
                    foreach($_POST['bao_gom'] as $item){
                        if(!empty($item)) insert_service($id, $item, 'bao_gom');
                    }
                }
                if(isset($_POST['khong_bao_gom'])){
                    foreach($_POST['khong_bao_gom'] as $item){
                        if(!empty($item)) insert_service($id, $item, 'khong_bao_gom');
                    }
                }

                // C. Lịch trình
                if(isset($_POST['lich_trinh'])){
                    foreach($_POST['lich_trinh'] as $index => $day){
                        $ngay_thu = $index + 1;
                        $tieu_de = $day['tieu_de'];
                        $hoat_dong = isset($day['hoat_dong']) ? $day['hoat_dong'] : [];
                        
                        if(!empty($tieu_de)){
                            insert_itinerary($id, $ngay_thu, $tieu_de, $hoat_dong);
                        }
                    }
                }

                // D. Xử lý Gallery (Upload thêm ảnh mới và tối ưu hóa)
                if(isset($_FILES['gallery'])){
                    $files = $_FILES['gallery'];
                    $count = count($files['name']);
                    for($i=0; $i<$count; $i++){
                        if($files['name'][$i] != ""){
                           
                            $file_item = [
                                'name' => $files['name'][$i],
                                'type' => $files['type'][$i],
                                'tmp_name' => $files['tmp_name'][$i],
                                'error' => $files['error'][$i],
                                'size' => $files['size'][$i]
                            ];
                            
                            $ten_anh_gallery = upload_and_optimize_image($file_item, "uploads/", null);
                            
                            if($ten_anh_gallery){
                                insert_gallery_image($id, "uploads/" . $ten_anh_gallery);
                            }
                        }
                    }
                } 
                
                header('location:index.php?act=admin-tours');
                exit();

            } else {
               
                if((isset($_GET['id']))&&($_GET['id']>0)){
                    $id = $_GET['id'];
                    $getone = getonetour($id);
                    $list_highlights = get_tour_highlights($id);
                    $list_gallery = get_tour_gallery($id);
                    $list_included = get_tour_services($id, 'bao_gom');
                    $list_excluded = get_tour_services($id, 'khong_bao_gom');
                    $list_itinerary = get_tour_itinerary($id);
                } else {
                    header('location:index.php?act=admin-tours');
                    exit();
                }
            }
            $adminFile = "view/admin/admin-edit_tour.php";
            break;
        
        case 'admin-update-status': 
            if(isset($_GET['id']) && isset($_GET['status'])){
                $id = $_GET['id'];
                $status_str = $_GET['status'];
                
                
                $status_code = 0; 
                if($status_str == 'confirmed') $status_code = 1;
                if($status_str == 'cancelled') $status_code = 2; 

                update_order_status($id, $status_code); 
            }
            
            header("Location: index.php?act=admin-bookings");
            exit();
            break;


        case 'admin-tickets':
            $adminFile="view/admin/admin-tickets.php";
            break;
        case 'admin-bookings':
            $list_bookings = get_all_bookings_admin();
            $adminFile="view/admin/admin-bookings.php";
            break;
        case 'admin-users':
            $getUser=getUser();
            $adminFile="view/admin/admin-users.php";
            break;
        case 'admin-lock-user':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                $uid = (int)$_GET['id'];
                $action = isset($_GET['action']) ? $_GET['action'] : 'toggle';
                if($action === 'lock'){
                    lockUser($uid);
                } elseif($action === 'unlock'){
                    unlockUser($uid);
                } else {
                    toggleLockUser($uid);
                }
            }
            header('location:index.php?act=admin-users');
            exit();
            break;
        case 'admin-del-user':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                $uid = (int)$_GET['id'];
                // Không cho xoá chính Admin đang đăng nhập
                if($uid === (int)$_SESSION['id']){
                    echo "<script>alert('Không thể xoá tài khoản đang đăng nhập!'); window.location.href='index.php?act=admin-users';</script>";
                    exit();
                }
                try {
                    deleteUser($uid);
                } catch (PDOException $e) {
                    if($e->getCode() == '23000'){
                        echo "<script>alert('Không thể xoá người dùng này vì họ đang có dữ liệu liên quan (đơn đặt tour).\\nHãy khoá tài khoản thay vì xoá.'); window.location.href='index.php?act=admin-users';</script>";
                        exit();
                    } else {
                        echo "Lỗi: " . $e->getMessage();
                        exit();
                    }
                }
            }
            header('location:index.php?act=admin-users');
            exit();
            break;
        case 'admin-contacts':
            $list_contact = get_contact();
            $adminFile="view/admin/admin-contacts.php";
            break;
        case 'admin-contact-read':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                update_contact_status((int)$_GET['id']);
            }
            echo json_encode(['ok' => true]);
            exit();
            break;
        case 'admin-content':
            $list_faq = getFaqs();
            $adminFile="view/admin/admin-content.php";
            break;
        case 'admin-faq-save':
            if(isset($_POST['luu_faq']) && $_POST['luu_faq']){
                $cau_hoi = $_POST['cau_hoi'];
                $tra_loi = $_POST['tra_loi'];
                $an_hien = isset($_POST['an_hien']) ? (int)$_POST['an_hien'] : 1;
                $faq_id  = isset($_POST['faq_id']) ? (int)$_POST['faq_id'] : 0;
                if($faq_id > 0){
                    // Sửa
                    updateFaq($faq_id, $cau_hoi, $tra_loi, $an_hien);
                } else {
                    // Thêm mới
                    addFaq($cau_hoi, $tra_loi, $an_hien);
                }
            }
            header('location:index.php?act=admin-content');
            exit();
            break;
        case 'admin-faq-delete':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                deleteFaq((int)$_GET['id']);
            }
            header('location:index.php?act=admin-content');
            exit();
            break;
        case 'admin-edit-faq':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                $faq_edit = getOneFaq((int)$_GET['id']);
                if(!$faq_edit){
                    header('location:index.php?act=admin-content');
                    exit();
                }
            } else {
                header('location:index.php?act=admin-content');
                exit();
            }
            $adminFile = "view/admin/admin-edit-faq.php";
            break;
        default:
            # code...
            break;
    }
    include "view/admin/sidebar.php";
    include $adminFile;
?>