<?php

    function add_contact($ho_ten, $email, $so_dt, $chu_de, $noi_dung){
        $conn = connectdb();
        $sql = "INSERT INTO tbl_lien_he (ho_ten, email, so_dt, chu_de, noi_dung) VALUES ('$ho_ten','$email','$so_dt','$chu_de','$noi_dung')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    }

    function get_contact(){
        $conn = connectdb();
        $sql = "SELECT * FROM tbl_lien_he ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        return $stmt->fetchAll();
    }

    function update_contact_status($id){
        $conn = connectdb();
        $sql = "UPDATE tbl_lien_he SET trang_thai='da_xu_ly' WHERE id=$id";
        $conn->exec($sql);
    }
?>