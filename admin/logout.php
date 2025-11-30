<?php
session_start();
ob_start();

if(isset($_SESSION['role'])) {
    unset($_SESSION['role']);
}
session_destroy();
header('Location:../index.php?act=home');
exit();
?>