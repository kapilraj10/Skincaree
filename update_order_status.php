<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "skincare_user", "skincare123", "skincaree_db");
if ($conn->connect_error) {
    die("Database connection failed");
}


if (isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status = strtolower(trim($_POST['status']));

    $allowed = ['pending', 'processing', 'completed', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
    }
}


header("Location: orders.php");
exit();
?>
