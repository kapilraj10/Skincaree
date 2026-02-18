<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


if(isset($_GET['delete'])){
    $cart_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    header("Location: cart.php");
    exit();
}

$cart_items = $conn->query("
    SELECT c.cart_id, p.product_name, p.price, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = $user_id
");

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart - Skincaree</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#ffe6f0;}
header{background:linear-gradient(135deg,#ff8fc7,#ff5c8a);color:white;padding:25px;text-align:center;border-radius:0 0 18px 18px;position:relative;}
header h1{margin:0;}
.top-links{position:absolute;top:25px;right:20px;}
.top-links a{color:white;text-decoration:none;font-weight:bold;margin-left:15px;}
.top-links a:hover{text-decoration:underline;color:#fff200;}
.container{max-width:1000px;margin:25px auto;padding:0 20px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th, td{border:1px solid #ccc;padding:12px;text-align:center;}
th{background:#6a5acd;color:white;}
.delete-btn{background:red;color:white;padding:5px 10px;border:none;border-radius:5px;cursor:pointer;}
.buy-btn{background:green;color:white;padding:8px 15px;border:none;border-radius:5px;cursor:pointer;}
</style>
</head>
<body>

<header>
<h1>My Cart</h1>
<div class="top-links">
    <a href="user_dashboard.php">Dashboard</a>
    <a href="my_orders.php">My Orders</a>
    <a href="logout.php">Logout</a>
</div>
</header>

<div class="container">
<?php if($cart_items->num_rows > 0): ?>
<form method="post" action="order.php">
<table>
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>
<?php while($row = $cart_items->fetch_assoc()): 
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
?>
<tr>
    <td><?= htmlspecialchars($row['product_name']) ?></td>
    <td><?= number_format($row['price']) ?> Rs.</td>
    <td><?= $row['quantity'] ?></td>
    <td><?= number_format($subtotal) ?> Rs.</td>
    <td><a class="delete-btn" href="?delete=<?= $row['cart_id'] ?>" onclick="return confirm('Remove item?')">Delete</a></td>
</tr>
<?php endwhile; ?>
<tr>
    <th colspan="3">Total</th>
    <th><?= number_format($total) ?> Rs.</th>
    <th><button class="buy-btn" type="submit" name="buy_all">Buy All</button></th>
</tr>
</table>
</form>
<?php else: ?>
<p>Your cart is empty.</p>
<?php endif; ?>
</div>

</body>
</html>