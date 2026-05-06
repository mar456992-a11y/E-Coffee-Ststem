<?php
    $conn = new mysqli("localhost","root","","coffee_system" );
    if($conn->connect_error){
        echo "<h1>Error Connection</h1>";
    }
?>