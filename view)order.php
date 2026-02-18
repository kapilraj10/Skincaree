<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['id']);

// Check if the order belongs to user
$check = $conn->query("SELECT * FROM orders WHERE order_id=$order_id AND user_id=$user_id");
if($check->num_rows == 0){
    die("Invalid order access.");
}

$sql = "SELECT oi.quantity, oi.price, p.product_name 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        WHERE oi.order_id=$order_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#fff;}
.container{max-width:800px;margin:40px auto;}
table{width:100%;border-collapse:collapse;}
th,td{border:1px solid #ccc;padding:10px;text-align:center;}
th{background:#6a5acd;color:white;}
</style>
</head>
<body>
<div class="container">
<h2>Order #<?= $order_id ?> Details</h2>
<?php if($result->num_rows > 0): ?>
<table>
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
</tr>
<?php 
$total = 0;
while($row = $result->fetch_assoc()):
$subtotal = $row['price'] * $row['quantity'];
$total += $subtotal;
?>
<tr>
    <td><?= htmlspecialchars($row['product_name']) ?></td>
    <td><?= number_format($row['price']) ?> Rs.</td>
    <td><?= $row['quantity'] ?></td>
    <td><?= number_format($subtotal) ?> Rs.</td>
</tr>
<?php endwhile; ?>
<tr>
    <th colspan="3">Total</th>
    <th><?= number_format($total) ?> Rs.</th>
</tr>
</table>
<?php else: ?>
<p>No items found in this order.</p>
<?php endif; ?>

<br>
<a href="my_orders.php">Go Back</a>
</div>
</body>
</html>
