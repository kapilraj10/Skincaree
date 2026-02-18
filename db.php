<?php
$host = "localhost";
$user = "skincare_user";
$pass = "skincare123";
$dbname = "skincaree_db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
