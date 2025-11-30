<?php
    function check_user($email,$pass){
        $conn=connectdb();
        $stmt = $conn->prepare("SELECT * FROM tbl_user WHERE email='$email' AND pass='$pass'");
        $stmt->execute();
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kq=$stmt->fetchAll();
        if(count($kq)>0){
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


?>