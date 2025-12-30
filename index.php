<?php
define('BASE_URL', '/CNweb');
session_start();
ob_start();
include "model/connectdb.php";
include "model/user.php";
include "model/tours.php";
include "config_sepay.php";
include "model/image_helper.php";
use SePay\Builders\CheckoutBuilder;


$act = isset($_GET['act']) ? $_GET['act'] : 'home';

// --- Logic CLIENT ---
if (strpos($act, 'admin-') === false) { 
    
    // 1. Xử lý logic và đặt tiêu đề TRƯỚC khi gọi header
    switch ($act) {
        case 'home':
            $pageTitle = "Trang chủ - TravelHub"; // Đặt tên cho tab trình duyệt
            $viewFile = "view/client/Home.php";   // Lưu tên file view vào biến tạm
            break;
            
        case 'tours':
            $getall=getall_tours();
            $pageTitle = "Danh sách Tour - TravelHub";
            // Gọi model lấy dữ liệu tour nếu cần
            $viewFile = "view/client/tours.php";
            break;
        case 'tours-detail':
            if((isset($_GET['id']))&&($_GET['id'])){
                $id=$_GET['id'];
                $tour_detail=getonetour($id);
                // 2. Lấy danh sách ảnh Gallery
                $gallery = get_tour_gallery($id);
                
                // 3. Lấy điểm nổi bật
                $highlights = get_tour_highlights($id);
                
                // 4. Lấy dịch vụ bao gồm
                $included = get_tour_services($id, 'bao_gom');
                
                // 5. Lấy dịch vụ không bao gồm
                $excluded = get_tour_services($id, 'khong_bao_gom');
                
                // 6. Lấy lịch trình (cần xử lý chuỗi JSON sau này ở view)
                $itinerary = get_tour_itinerary($id);

                $pageTitle = $tour_detail['ten_tour'] . " - TravelHub";
                $viewFile = "view/client/tours-detail.php";
            } else{
                header("Location: index.php?act=tours");
                exit();
            }
            $viewFile= "view/client/tours-detail.php";
            break;   
        case 'book-tour':
            if (!isset($_SESSION['id'])) {
        echo "<script>
                alert('Phiên đăng nhập đã hết hạn hoặc chưa cập nhật. Vui lòng đăng nhập lại!'); 
                window.location.href='admin/login.php';
              </script>";
        exit(); // Dừng ngay lập tức, không cho chạy xuống đoạn insert bên dưới
    }
            if(isset($_POST['btn_dat_tour']) && ($_POST['btn_dat_tour'])){
                $id_user=$_SESSION['id'];
                $id_tour = $_POST['id_tour'];
                $ho_ten = $_POST['ho_ten'];
                $email = $_POST['email'];
                $so_dien_thoai = $_POST['so_dien_thoai'];
                $dia_chi = $_POST['dia_chi'];
                $ghi_chu = $_POST['ghi_chu'];
                // Xử lý ngày tháng (chuyển về định dạng Y-m-d cho MySQL)
                $ngay_khoi_hanh = date('Y-m-d', strtotime($_POST['ngay_khoi_hanh']));
                
                $so_nguoi_lon = $_POST['so_nguoi_lon'];
                $so_tre_em = $_POST['so_tre_em'];
                $tong_tien = $_POST['tong_tien']; 

                // Gọi hàm model (nhớ include model chứa hàm này)
                $booking_id=insert_booking($id_user,$id_tour, $ho_ten, $email, $so_dien_thoai, $dia_chi, $ngay_khoi_hanh, $so_nguoi_lon, $so_tre_em, $tong_tien, $ghi_chu);
                
                // Chuyển hướng sang xử lý thanh toán SePay
                header("Location: index.php?act=sepay_checkout&id=" . $booking_id);
                exit();
            }
            break;
        case 'sepay_checkout':
            if(isset($_GET['id']) && $_GET['id'] > 0){
                $id_booking = $_GET['id'];
                $booking = get_booking_by_id($id_booking); 
                
                if($booking){

                    // 2. Lấy ID Tour TỪ trong thông tin Booking ra
                    $id_tour = $booking['id_tour']; 

                    // 3. Bây giờ mới gọi hàm lấy thông tin Tour
                    $tentour = getonetour($id_tour);

                    // Kiểm tra xem có lấy được tên tour không để tránh lỗi
                    $ten_tour_str = isset($tentour['ten_tour']) ? $tentour['ten_tour'] : 'Tour';
                    if(strlen($ten_tour_str) > 25) {
                    $ten_tour_str = substr($ten_tour_str, 0, 25) . '...';
                    }

                    // 1. Chuẩn bị dữ liệu để truyền sang View
                    $ngan_hang = 'TPBank'; 
                    $so_tai_khoan = '65938915249'; 
                    $chu_tai_khoan = 'TRAVELHUB';
                    
                    // Tạo nội dung chuyển khoản: DH + Mã đơn
                    $noi_dung_ck = 'Thanh toán '.$ten_tour_str.' với mã tour DH' . $booking['id'];
                    
                    
                    // Tạo Link QR Code
                    $qr_url = "https://qr.sepay.vn/img?bank=$ngan_hang&acc=$so_tai_khoan&amount={$booking['tong_tien']}&des=" . urlencode($noi_dung_ck) . "&template=compact";

                    // 2. Gọi file View hiển thị
                    // Các biến $booking, $qr_url... ở trên sẽ được dùng trong file này
                    include "view/client/sepay_payment.php";

                    // 3. Dừng xử lý để không hiện Header/Footer mặc định của web (vì trang thanh toán thường đứng riêng)
                    exit(); 
                } else {
                    echo "Không tìm thấy đơn hàng.";
                }
            }
            break;
        case 'order-status':
            if (isset($_GET['id']) && $_GET['id'] > 0) {
                // 1. Lấy ID đơn hàng
                $id_booking = $_GET['id'];
                
                // 2. Gọi file view vừa tạo
                include "view/client/order-status.php";
                
                // 3. Dừng chương trình tại đây
                // Lý do: File view này đã có thẻ <html>, <head> riêng.
                // Nếu không có exit(), nó sẽ tiếp tục chạy xuống dưới và include thêm header/footer chung của web gây vỡ giao diện.
                exit(); 
            } else {
                // Nếu không có ID thì về trang chủ
                header("Location: index.php");
                exit();
            }
            break;
        case 'contact':
            $pageTitle = "Liên hệ với chúng tôi";
            $viewFile = "view/client/contact.php";
            break;
        case 'tickets':
            $pageTitle = "Vé Vui Chơi - TravelHub";
            $viewFile = "view/client/tickets.php";
            break;  
        case 'flights':
            $pageTitle = "Vé Máy Bay - TravelHub";
            $viewFile = "view/client/flights.php";
            break;   
        default:
            $pageTitle = "Trang chủ - TravelHub";
            $viewFile = "view/client/home.php";
            break;
    }

    // 2. Lắp ráp giao diện theo thứ tự
    include "view/client/header.php"; 
    include $viewFile;                
    include "view/client/footer.php"; 
} else{
    if((isset($_SESSION['role']))&&($_SESSION['role']==1)){

    }else{
        header('location:admin/login.php');
        exit();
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
        $gia_tre_em = 0; // Hoặc lấy từ $_POST nếu có
        $danh_muc = $_POST['danh_muc'];
        $danh_gia = $_POST['danh_gia'];
        $so_luot_danh_gia = $_POST['so_luot_danh_gia'];
        $so_nguoi_toi_da = $_POST['so_nguoi_toi_da'];
        $mo_ta_chi_tiet = $_POST['mo_ta_chi_tiet'];
        $diem_khoi_hanh = $_POST['diem_khoi_hanh'];
        $diem_ket_thuc = $_POST['diem_ket_thuc'];
        $do_tuoi_toi_thieu = $_POST['do_tuoi_toi_thieu'];
        $chinh_sach_huy = $_POST['chinh_sach_huy'];

        // 2. XỬ LÝ ẢNH ĐẠI DIỆN (Thay thế đoạn move_uploaded_file cũ)
        // Gọi hàm tối ưu: Tự động đổi tên, resize, nén WebP
        $ten_anh_moi = upload_and_optimize_image($_FILES['anh_dai_dien'], "uploads/", null);
        
        if ($ten_anh_moi) {
            // Database của bạn đang lưu kèm chữ "uploads/", nên ta ghép vào cho đồng bộ
            $anh_dai_dien = "uploads/" . $ten_anh_moi;
        } else {
            $anh_dai_dien = ""; // Không có ảnh hoặc lỗi
        }

        // 3. Chèn vào Database
        $id_tour_moi = insert_tours($ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy);

        if($id_tour_moi){
            // --- Xử lý các thông tin phụ (Giữ nguyên logic cũ) ---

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

            // E. Xử lý Gallery (Cũng nên tối ưu luôn)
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

                        // Gọi hàm tối ưu cho từng ảnh trong gallery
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
           // Mã lỗi 23000 là lỗi ràng buộc khóa ngoại
           if ($e->getCode() == '23000') {
               echo "<script>
                   alert('Không thể xóa Tour này vì đang có Khách đặt (Booking) hoặc dữ liệu liên quan!\\nHãy xóa Booking trước hoặc chỉ Ẩn tour đi.');
                   window.location.href='index.php?act=admin-tours';
               </script>";
               exit();
           } else {
               // Các lỗi khác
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

                // 2. XỬ LÝ ẢNH ĐẠI DIỆN (QUAN TRỌNG)
                // Lấy tên ảnh cũ từ input hidden (Bạn phải thêm input này ở file view/admin/admin-edit_tour.php)
                $anh_cu_full = isset($_POST['anh_dai_dien_cu']) ? $_POST['anh_dai_dien_cu'] : "";
                
                // Tách bỏ "uploads/" để lấy tên file gốc đưa vào hàm xử lý
                $anh_cu_filename = str_replace("uploads/", "", $anh_cu_full);

                // Gọi hàm tối ưu:
                // - Nếu chọn ảnh mới: Upload ảnh mới, xóa ảnh cũ, trả về tên mới.
                // - Nếu KHÔNG chọn ảnh mới: Trả về lại tên ảnh cũ ($anh_cu_filename).
                $ten_anh_moi = upload_and_optimize_image($_FILES['anh_dai_dien'], "uploads/", $anh_cu_filename);

                if ($ten_anh_moi) {
                    $anh_dai_dien = "uploads/" . $ten_anh_moi;
                } else {
                    $anh_dai_dien = ""; // Trường hợp xấu nhất
                }

                // 3. Cập nhật thông tin chính vào Database
                update_tour($id, $ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy);
                
                // 4. Cập nhật các thông tin chi tiết (Xóa cũ -> Thêm mới)
                clear_tour_details($id); // Xóa highlights, services, itinerary cũ
                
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
                            // Tạo mảng file giả lập để gửi vào hàm
                            $file_item = [
                                'name' => $files['name'][$i],
                                'type' => $files['type'][$i],
                                'tmp_name' => $files['tmp_name'][$i],
                                'error' => $files['error'][$i],
                                'size' => $files['size'][$i]
                            ];
                            
                            // Gọi hàm tối ưu cho từng ảnh trong gallery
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
                // --- Phần hiển thị form sửa (GET) ---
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
        case 'admin-tickets':
            $adminFile="view/admin/admin-tickets.php";
            break;
        case 'admin-bookings':
           $adminFile="view/admin/admin-bookings.php";
            break;
        case 'admin-users':
             $adminFile="view/admin/admin-users.php";
            break;
        case 'admin-contacts':
             $adminFile="view/admin/admin-contacts.php";
            break;
        case 'admin-content':
            $adminFile="view/admin/admin-content.php";
            break;
        default:
            # code...
            break;
    }
    include "view/admin/sidebar.php";
    include $adminFile;
   
}
?>