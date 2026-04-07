<?php

require_once 'connectdb.php';

function getBookingsByUserId($user_id) {
  
    $conn = connectdb(); 

    if ($conn === null) {
        return []; 
    }

   
    $sql = "SELECT b.*, t.ten_tour as tour_name, t.anh_dai_dien as image 
            FROM bang_dat_tour b
            JOIN bang_tour_du_lich t ON b.id_tour = t.id
            WHERE b.id_user = ? 
            ORDER BY b.id DESC"; 
            
            
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
       
        return [];
    }
}
?>