<?php

require_once 'vendor/autoload.php'; 

use SePay\SePayClient;


define('SEPAY_API_KEY', 'SP-TEST-LV337396'); 
define('SEPAY_SECRET_KEY', 'spsk_test_EcCLPEj7myMNQyHbDMsW3ATahVwHaxhY'); 

function getSePayClient() {
    return new SePayClient(
        SEPAY_API_KEY,
        SEPAY_SECRET_KEY,
        'test'
    );
}
?>