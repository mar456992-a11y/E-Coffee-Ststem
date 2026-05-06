<?php
    include "../config/db.php";
    $sql = "DELETE FROM orders";
    $conn->query($sql);
    
    echo "success";
?>