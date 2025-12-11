<?php
// CNweb/config_sepay.php
require_once 'vendor/autoload.php'; // Load thư viện SePay vừa cài

use SePay\SePayClient;

// Thay thế bằng thông tin thật của bạn lấy tại my.sepay.vn
define('SEPAY_API_KEY', 'SP-TEST-LV337396'); // API Key
define('SEPAY_SECRET_KEY', 'spsk_test_EcCLPEj7myMNQyHbDMsW3ATahVwHaxhY'); // Secret Key

function getSePayClient() {
    return new SePayClient(
        SEPAY_API_KEY,
        SEPAY_SECRET_KEY,
        'sandbox' // Đổi thành 'live' khi chạy thật
    );
}
?>