<?php
$servername = "localhost";
$username = "skincare_user"; // your MySQL username
$password = "skincare123";     // your MySQL password
$dbname = "skincaree_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>