<?php
    function check_user($email,$pass){
        $conn=connectdb();
        $stmt = $conn->prepare("SELECT * FROM tbl_user WHERE email='$email' AND pass='$pass'");
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kq=$stmt->fetchAll();
        if(count($kq)>0){
            // Kiểm tra tài khoản có bị khoá không
            if(isset($kq[0]['is_locked']) && $kq[0]['is_locked'] == 1){
                return 'locked'; // Trả về chuỗi đặc biệt để báo bị khoá
            }
            return $kq[0];
        }else{
            return null;
        }
    }

    function dangky($name,$email,$sdt,$pass){
        $conn=connectdb();
        $sql = "INSERT INTO tbl_user (name,email,sdt,pass)
                VALUES ('$name', '$email', '$sdt','$pass')";
  
        $conn->exec($sql);
    }

    function getUser(){
        $conn = connectdb();
        $sql = "SELECT * FROM tbl_user";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        return $stmt->fetchAll();
    }

    function toggleLockUser($id){
        $conn = connectdb();
        // Toggle: nếu đang khoá thì mở, đang mở thì khoá
        $stmt = $conn->prepare("UPDATE tbl_user SET is_locked = IF(is_locked=1, 0, 1) WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    function lockUser($id){
        $conn = connectdb();
        $stmt = $conn->prepare("UPDATE tbl_user SET is_locked = 1 WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    function unlockUser($id){
        $conn = connectdb();
        $stmt = $conn->prepare("UPDATE tbl_user SET is_locked = 0 WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    function deleteUser($id){
        $conn = connectdb();
        $sql = "DELETE FROM tbl_user WHERE id=$id";
        $conn->exec($sql);
    }

?>