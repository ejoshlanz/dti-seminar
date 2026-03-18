<?php
 $server_name="localhost";
 $db_name="dti_qr_checkin";
 $userid="root";
 $password="";
 $port="3307";

 $conn = new mysqli($server_name, $userid, $password, $db_name, $port);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

?>