<?php

if (!isset($act)) {
    $act = 'home';
}
    switch ($act) {
        case 'home':
            $hot_tours = get_hot_tours(4);
            $pageTitle = "Trang chủ - TravelHub"; 
            $viewFile = "view/client/Home.php";   
            break;
            
        case 'tours':
            $diem_den = isset($_GET['diem_den']) ? $_GET['diem_den'] : "";
            $danh_muc = isset($_GET['danh_muc']) ? $_GET['danh_muc'] : "";
            $muc_gia = isset($_GET['muc_gia']) ? (int)$_GET['muc_gia'] : 0;
            $sap_xep = isset($_GET['sap_xep']) ? $_GET['sap_xep'] : "";
            
            $getall = getall_tours($diem_den, $danh_muc, $muc_gia, $sap_xep);
            $pageTitle = "Danh sách Tour - TravelHub";
            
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
                
                // 6. Lấy lịch trình 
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
        exit(); 
    }
            if(isset($_POST['btn_dat_tour']) && ($_POST['btn_dat_tour'])){
                $id_user=$_SESSION['id'];
                $id_tour = $_POST['id_tour'];
                $ho_ten = $_POST['ho_ten'];
                $email = $_POST['email'];
                $so_dien_thoai = $_POST['so_dien_thoai'];
                $dia_chi = $_POST['dia_chi'];
                $ghi_chu = $_POST['ghi_chu'];
                
                $ngay_khoi_hanh = date('Y-m-d', strtotime($_POST['ngay_khoi_hanh']));
                
                $so_nguoi_lon = $_POST['so_nguoi_lon'];
                $so_tre_em = $_POST['so_tre_em'];
                $tong_tien = $_POST['tong_tien']; 

                
                $booking_id=insert_booking($id_user,$id_tour, $ho_ten, $email, $so_dien_thoai, $dia_chi, $ngay_khoi_hanh, $so_nguoi_lon, $so_tre_em, $tong_tien, $ghi_chu);
                
                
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

                    
                    $ten_tour_str = isset($tentour['ten_tour']) ? $tentour['ten_tour'] : 'Tour';
                    if(strlen($ten_tour_str) > 25) {
                    $ten_tour_str = substr($ten_tour_str, 0, 25) . '...';
                    }

                    
                    $ngan_hang = 'TPBank'; 
                    $so_tai_khoan = '65938915249'; 
                    $chu_tai_khoan = 'TRAVELHUB';
                    
                    
                    $noi_dung_ck = 'Thanh toán '.$ten_tour_str.' với mã tour DH' . $booking['id'];
                    
                    
                    
                    $qr_url = "https://qr.sepay.vn/img?bank=$ngan_hang&acc=$so_tai_khoan&amount={$booking['tong_tien']}&des=" . urlencode($noi_dung_ck) . "&template=compact";

                  
                    include "view/client/sepay_payment.php";

                    
                    exit(); 
                } else {
                    echo "Không tìm thấy đơn hàng.";
                }
            }
            break;
        case 'order-status':
            if (isset($_GET['id']) && $_GET['id'] > 0) {
                $id_booking = $_GET['id'];
                
                include "view/client/order-status.php";
                
                exit(); 
            } else {
                header("Location: index.php");
                exit();
            }
            break;
        case 'contact':
            if(isset($_POST['gui_lien_he']) && $_POST['gui_lien_he']){
                $ho_ten   = $_POST['ho_ten'];
                $email    = $_POST['email'];
                $so_dt    = $_POST['so_dt'];
                $chu_de   = $_POST['chu_de'];
                $noi_dung = $_POST['noi_dung'];
                add_contact($ho_ten, $email, $so_dt, $chu_de, $noi_dung);
                header("Location: index.php?act=contact&success=1");
                exit();
            }
            $list_faq = getFaqs();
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
        case 'my-orders':
            
            if (!isset($_SESSION['id'])) {
                header("Location: admin/login.php");
                exit();
            }
            
            include_once "model/booking.php";
            $my_orders = getBookingsByUserId($_SESSION['id']);
            
            $pageTitle = "Đơn hàng của tôi - TravelHub";
            $viewFile = "view/client/my-orders.php";
            break;
        default:
            $pageTitle = "Trang chủ - TravelHub";
            $viewFile = "view/client/home.php";
            break;
    }

    
    include "view/client/header.php"; 
    include $viewFile;                
    include "view/client/footer.php"; 
?>