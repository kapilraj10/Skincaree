<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders
$orders = $conn->query("
    SELECT o.*, oi.product_id, p.product_name, p.price, oi.quantity
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE o.user_id=$user_id
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:'Segoe UI',sans-serif;background:#ffe6f0;margin:0;padding:0;}
header{background:linear-gradient(135deg,#ff8fc7,#ff5c8a);color:white;padding:25px;text-align:center;}
header a{color:white;text-decoration:none;font-weight:bold;margin-left:15px;}
header a:hover{text-decoration:underline;color:#fff200;}
.container{max-width:1000px;margin:25px auto;padding:0 20px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th, td{border:1px solid #ccc;padding:12px;text-align:center;}
th{background:#6a5acd;color:white;}
</style>
</head>
<body>

<header>
<h1>My Orders</h1>
<a href="user_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</header>

<div class="container">
<?php if($orders->num_rows>0): ?>
<table>
<tr>
    <th>Order ID</th>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
</tr>
<?php
$current_order = 0;
while($row = $orders->fetch_assoc()):
$total = $row['price'] * $row['quantity'];
?>
<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= htmlspecialchars($row['product_name']) ?></td>
    <td><?= number_format($row['price']) ?> Rs.</td>
    <td><?= $row['quantity'] ?></td>
    <td><?= number_format($total) ?> Rs.</td>
    <td><?= $row['status'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>No orders yet.</p>
<?php endif; ?>
</div>
</body>
</html>