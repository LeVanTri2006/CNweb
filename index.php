<?php
define('BASE_URL', '/CNweb');
session_start();
ob_start();
include "model/connectdb.php";
include "model/user.php";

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
            $pageTitle = "Danh sách Tour - TravelHub";
            // Gọi model lấy dữ liệu tour nếu cần
            $viewFile = "view/client/tours.php";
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
            $adminFile="view/admin/admin-tours.php";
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