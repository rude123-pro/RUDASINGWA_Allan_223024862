<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "classic_hotel_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 


echo "<p style='color:green; text-align:center;'>Database connected successfully! Good job, Allan.</p>";
?>