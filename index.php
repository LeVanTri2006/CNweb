<?php
define('BASE_URL', '/CNweb');
define('IS_ADMIN_ACCESS', true);
session_start();
ob_start();
include "model/connectdb.php";
include "model/user.php";
include "model/tours.php";
include "model/FAQ.php";
include "model/contact.php";
include "config_sepay.php";
include "model/image_helper.php";
use SePay\Builders\CheckoutBuilder;

$act = isset($_GET['act']) ? $_GET['act'] : 'home';

// --- ĐIỀU HƯỚNG BẰNG CONTROLLER ---
if (strpos($act, 'admin-') === false) { 
    // Luồng cho Khách Hàng (Logic, View hiển thị)
    include "controller/client_controller.php";
} else {
    // Luồng cho Quản Trị Viên (Kiểm tra quyền, xử lý CRUD)
    if((isset($_SESSION['role']))&&($_SESSION['role']==1)){
        include "controller/admin_controller.php";
    }else{
        header('location:admin/login.php');
        exit();
    }
}
?>