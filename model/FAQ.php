<?php
    function getFaqs(){
        $conn = connectdb();
        $sql = "SELECT * FROM tbl_faq ORDER BY id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function addFaq($cau_hoi, $tra_loi, $an_hien){
        $conn = connectdb();
        $sql = "INSERT INTO tbl_faq (cau_hoi, tra_loi, an_hien) VALUES ('$cau_hoi', '$tra_loi', '$an_hien')";
        $conn->exec($sql);
    }

    function updateFaq($id, $cau_hoi, $tra_loi, $an_hien){
        $conn = connectdb();
        $sql = "UPDATE tbl_faq SET cau_hoi='$cau_hoi', tra_loi='$tra_loi', an_hien='$an_hien' WHERE id=$id";
        $conn->exec($sql);
    }

    function deleteFaq($id){
        $conn = connectdb();
        $sql = "DELETE FROM tbl_faq WHERE id=$id";
        $conn->exec($sql);
    }

    function getOneFaq($id){
        $conn = connectdb();
        $stmt = $conn->prepare("SELECT * FROM tbl_faq WHERE id=$id");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return isset($result[0]) ? $result[0] : null;
    }
    
?>