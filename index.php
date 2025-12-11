<?php
define('BASE_URL', '/CNweb');
session_start();
ob_start();
include "model/connectdb.php";
include "model/user.php";
include "model/tours.php";
include "config_sepay.php";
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
            
            // 1. Lấy thông tin đơn hàng từ DB (Cần hàm get_booking_by_id ở model/tours.php như câu trả lời trước)
            $booking = get_booking_by_id($id_booking); 
            
            if(isset($_GET['id']) && $_GET['id'] > 0){
                $id_booking = $_GET['id'];
                
                // Lấy thông tin đơn hàng
                $booking = get_booking_by_id($id_booking); 
                
                if($booking){
                    try {
                        $sepay = getSePayClient();

                        // 1. Tạo dữ liệu thanh toán
                        $checkoutData = CheckoutBuilder::make()
                            ->paymentMethod('BANK_TRANSFER')
                            ->currency('VND')
                            ->orderInvoiceNumber('DH' . $booking['id'])
                            ->orderAmount($booking['tong_tien'])
                            ->operation('PURCHASE')
                            ->orderDescription('Thanh toan ma tour DH ' . $booking['id'])
                            ->build();

                        // 2. Lấy môi trường hiện tại (sandbox/live) từ cấu hình
                        $env = $sepay->getEnvironment();

                        // 3. Sinh mã HTML của Form
                        // Tham số thứ 3 là các thuộc tính HTML của thẻ <form>
                        // Ta thêm 'id' để JS nhận diện và 'no_submit_button' để ẩn nút bấm đi
                        $formHtml = $sepay->checkout()->generateFormHtml(
                            $checkoutData, 
                            $env, 
                            ['id' => 'sepay_form', 'no_submit_button' => true]
                        );

                        // 4. Xuất HTML ra trình duyệt
                        echo '<!DOCTYPE html>
                        <html>
                        <head>
                            <meta charset="UTF-8">
                            <title>Đang chuyển hướng...</title>
                            <style>
                                body { font-family: sans-serif; text-align: center; padding-top: 100px; }
                                .loader { border: 5px solid #f3f3f3; border-top: 5px solid #3498db; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 20px auto; }
                                @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
                            </style>
                        </head>
                        <body>';
                        
                        // Hiển thị form (đang bị ẩn nút)
                        echo $formHtml;
                        
                        // Hiển thị biểu tượng loading
                        echo '<div class="loader"></div>';
                        echo '<h3>Đang chuyển hướng đến cổng thanh toán an toàn...</h3>';
                        echo '<p>Vui lòng không tắt trình duyệt.</p>';

                        // 5. Script tự động Submit Form
                        // SDK có sẵn hàm hỗ trợ sinh script này
                        echo $sepay->checkout()->generateAutoSubmitScript('sepay_form');
                        
                        echo '</body></html>';
                        exit(); // Dừng xử lý để đảm bảo chỉ hiện trang này
                        
                    } catch (Exception $e) {
                        echo "Lỗi tạo thanh toán: " . $e->getMessage();
                    }
                } else {
                    echo "Không tìm thấy đơn hàng.";
                }
            }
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
                $ten_tour=$_POST['ten_tour'];
                $dia_diem=$_POST['dia_diem'];
                $thoi_gian=$_POST['thoi_gian'];
                $gia_nguoi_lon=$_POST['gia'];
                $gia_tre_em=0;
                $danh_muc=$_POST['danh_muc'];
                $danh_gia=$_POST['danh_gia'];
                $so_luot_danh_gia=$_POST['so_luot_danh_gia'];
                $so_nguoi_toi_da=$_POST['so_nguoi_toi_da'];
                $mo_ta_chi_tiet=$_POST['mo_ta_chi_tiet'];
                $diem_khoi_hanh=$_POST['diem_khoi_hanh'];
                $diem_ket_thuc=$_POST['diem_ket_thuc'];
                $do_tuoi_toi_thieu=$_POST['do_tuoi_toi_thieu'];
                $chinh_sach_huy=$_POST['chinh_sach_huy'];

                
                $target_dir = "uploads/";
                    $target_file = $target_dir . basename($_FILES["anh_dai_dien"]["name"]);
                    $anh_dai_dien=$target_file;
                    $uploadOk = 1;
                    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" 
                    && $imageFileType != "gif" ) {
                        $uploadOk = 0;
                    }
                if($uploadOk==1){
                    move_uploaded_file($_FILES["anh_dai_dien"]["tmp_name"], $target_file);
                    //insert_tours($ten_tour,$dia_diem,$thoi_gian,$gia_nguoi_lon,$gia_tre_em,$danh_muc,$anh_dai_dien,$danh_gia,$so_luot_danh_gia,$so_nguoi_toi_da,$mo_ta_chi_tiet,$diem_khoi_hanh,$diem_ket_thuc,$do_tuoi_toi_thieu,$chinh_sach_huy);
                    $id_tour_moi =insert_tours($ten_tour,$dia_diem,$thoi_gian,$gia_nguoi_lon,$gia_tre_em,$danh_muc,$anh_dai_dien,$danh_gia,$so_luot_danh_gia,$so_nguoi_toi_da,$mo_ta_chi_tiet,$diem_khoi_hanh,$diem_ket_thuc,$do_tuoi_toi_thieu,$chinh_sach_huy);

                    if($id_tour_moi){
                    if(isset($_POST['diem_noi_bat'])){
                        foreach($_POST['diem_noi_bat'] as $item){
                            if(!empty($item)) insert_highlight($id_tour_moi, $item);
                        }
                    }

                    // 2. Xử lý Dịch vụ Bao gồm
                    if(isset($_POST['bao_gom'])){
                        foreach($_POST['bao_gom'] as $item){
                            if(!empty($item)) insert_service($id_tour_moi, $item, 'bao_gom');
                        }
                    }

                    // 3. Xử lý Dịch vụ Không bao gồm
                    if(isset($_POST['khong_bao_gom'])){
                        foreach($_POST['khong_bao_gom'] as $item){
                            if(!empty($item)) insert_service($id_tour_moi, $item, 'khong_bao_gom');
                        }
                    }

                    // 4. Xử lý Lịch trình (Phức tạp nhất)
                    if(isset($_POST['lich_trinh'])){
                        // $_POST['lich_trinh'] là mảng các ngày: [0 => [...], 1 => [...]]
                        foreach($_POST['lich_trinh'] as $index => $day){
                            $ngay_thu = $index + 1;
                            $tieu_de = $day['tieu_de'];
                            $hoat_dong = isset($day['hoat_dong']) ? $day['hoat_dong'] : []; // Mảng các hoạt động
                            
                            if(!empty($tieu_de)){
                                insert_itinerary($id_tour_moi, $ngay_thu, $tieu_de, $hoat_dong);
                            }
                        }
                    }

                    // 5. Xử lý Gallery (Upload nhiều ảnh)
                    if(isset($_FILES['gallery'])){
                        $files = $_FILES['gallery'];
                        $count = count($files['name']);
                        for($i=0; $i<$count; $i++){
                            if($files['name'][$i] != ""){
                                $path = "uploads/" . time() . "_" . basename($files['name'][$i]); // Thêm time() để tránh trùng tên
                                move_uploaded_file($files['tmp_name'][$i], $path);
                                insert_gallery_image($id_tour_moi, $path);
                            }
                        }
                    } 
                    }
                        header("Location: index.php?act=admin-tours");
                        exit();
                }else{
                    echo "<script>alert('Lỗi: File ảnh không hợp lệ!');</script>";
                }

                
        
                
            }
            $getall=getall_tours();

            $adminFile="view/admin/admin-tours.php";
            break;
        case 'del_tour':
           if((isset($_GET['id']))&&($_GET['id']>0)){
            delete_tour($_GET['id']);
           }
           header('location:index.php?act=admin-tours');
           exit();
            break;
        case 'admin-edit_tour':
           if((isset($_POST['edit_tour']))&&($_POST['edit_tour'])){
            $id=$_POST['id'];
            $ten_tour=$_POST['ten_tour'];
            $dia_diem=$_POST['dia_diem'];
            $thoi_gian=$_POST['thoi_gian'];
            $gia_nguoi_lon=$_POST['gia'];
            $gia_tre_em = $gia_nguoi_lon * 0.5;
            $danh_muc=$_POST['danh_muc'];
           
            $danh_gia=$_POST['danh_gia'];
            $so_luot_danh_gia=$_POST['so_luot_danh_gia'];
            $so_nguoi_toi_da=$_POST['so_nguoi_toi_da'];
            $mo_ta_chi_tiet=$_POST['mo_ta_chi_tiet'];
            $diem_khoi_hanh=$_POST['diem_khoi_hanh'];
            $diem_ket_thuc=$_POST['diem_ket_thuc'];
            $do_tuoi_toi_thieu=$_POST['do_tuoi_toi_thieu'];
            $chinh_sach_huy=$_POST['chinh_sach_huy'];
            if($_FILES["anh_dai_dien"]["name"] !=""){
                $target_dir = "uploads/";
                    $target_file = $target_dir . basename($_FILES["anh_dai_dien"]["name"]);
                    $anh_dai_dien=$target_file;
                    $uploadOk = 1;
                    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" 
                    && $imageFileType != "gif" ) {
                        $uploadOk = 0;
                    }
                if($uploadOk==1){
                    move_uploaded_file($_FILES["anh_dai_dien"]["tmp_name"], $target_file);
                    //insert_tours($ten_tour,$dia_diem,$thoi_gian,$gia_nguoi_lon,$gia_tre_em,$danh_muc,$anh_dai_dien,$danh_gia,$so_luot_danh_gia,$so_nguoi_toi_da,$mo_ta_chi_tiet,$diem_khoi_hanh,$diem_ket_thuc,$do_tuoi_toi_thieu,$chinh_sach_huy);
                    
                }else{
                    echo "<script>alert('Lỗi: File ảnh không hợp lệ!');</script>";
                }

            }else{
                $anh_dai_dien="";
            }

            update_tour($id, $ten_tour, $dia_diem, $thoi_gian, $gia_nguoi_lon, $gia_tre_em, $danh_muc, $anh_dai_dien, $danh_gia, $so_luot_danh_gia, $so_nguoi_toi_da, $mo_ta_chi_tiet, $diem_khoi_hanh, $diem_ket_thuc, $do_tuoi_toi_thieu, $chinh_sach_huy);
            clear_tour_details($id);
            $id_tour_moi = $id;
                    if($id_tour_moi){
                    if(isset($_POST['diem_noi_bat'])){
                        foreach($_POST['diem_noi_bat'] as $item){
                            if(!empty($item)) insert_highlight($id_tour_moi, $item);
                        }
                    }

                    // 2. Xử lý Dịch vụ Bao gồm
                    if(isset($_POST['bao_gom'])){
                        foreach($_POST['bao_gom'] as $item){
                            if(!empty($item)) insert_service($id_tour_moi, $item, 'bao_gom');
                        }
                    }

                    // 3. Xử lý Dịch vụ Không bao gồm
                    if(isset($_POST['khong_bao_gom'])){
                        foreach($_POST['khong_bao_gom'] as $item){
                            if(!empty($item)) insert_service($id_tour_moi, $item, 'khong_bao_gom');
                        }
                    }

                    // 4. Xử lý Lịch trình (Phức tạp nhất)
                    if(isset($_POST['lich_trinh'])){
                        // $_POST['lich_trinh'] là mảng các ngày: [0 => [...], 1 => [...]]
                        foreach($_POST['lich_trinh'] as $index => $day){
                            $ngay_thu = $index + 1;
                            $tieu_de = $day['tieu_de'];
                            $hoat_dong = isset($day['hoat_dong']) ? $day['hoat_dong'] : []; // Mảng các hoạt động
                            
                            if(!empty($tieu_de)){
                                insert_itinerary($id_tour_moi, $ngay_thu, $tieu_de, $hoat_dong);
                            }
                        }
                    }

                    // 5. Xử lý Gallery (Upload nhiều ảnh)
                    if(isset($_FILES['gallery'])){
                        $files = $_FILES['gallery'];
                        $count = count($files['name']);
                        for($i=0; $i<$count; $i++){
                            if($files['name'][$i] != ""){
                                $path = "uploads/" . time() . "_" . basename($files['name'][$i]); // Thêm time() để tránh trùng tên
                                move_uploaded_file($files['tmp_name'][$i], $path);
                                insert_gallery_image($id_tour_moi, $path);
                            }
                        }
                    } 
                    }
                header('location:index.php?act=admin-tours');
                exit();

                    
            
           }else{
            if((isset($_GET['id']))&&($_GET['id']>0)){
                $id = $_GET['id'];
                $getone= getonetour($id);
                $list_highlights = get_tour_highlights($id);
                $list_gallery = get_tour_gallery($id);
                $list_included = get_tour_services($id, 'bao_gom');
                $list_excluded = get_tour_services($id, 'khong_bao_gom');
                $list_itinerary = get_tour_itinerary($id);
            }else{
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
             $adminFile="view/admin/admin-bookings.php";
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