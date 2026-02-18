<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// DB Connection
$conn = new mysqli("localhost", "skincare_user", "skincare123", "skincaree_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

// Fetch all orders (one row per order)
$orders = $conn->query("
    SELECT 
        o.order_id,
        o.user_id,
        o.total,
        o.status,
        o.created_at,
        u.name AS customer_name
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Orders - Skincaree</title>
<style>
body {
    font-family: Segoe UI, sans-serif;
    background: #ffeef5;
    margin:0;
}
h2 {
    color:#6a5acd;
    margin-left:20px;
}
table {
    width:96%;
    margin:20px auto;
    border-collapse:collapse;
    background: rgba(255,255,255,0.6);
}
th {
    background:#7a68d9;
    color:white;
    padding:12px;
    text-align:center;
}
td {
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
select {
    padding:5px;
    border-radius:6px;
}
.back-btn {
    margin-left:20px;
    text-decoration:none;
    background:#6a5acd;
    color:white;
    padding:8px 14px;
    border-radius:4px;
}
.back-btn:hover { opacity:.85; }
</style>
</head>
<body>

<h2>All Orders</h2>
<a class="back-btn" href="admin_dashboard.php">← Back to Dashboard</a>

<table>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Products</th>
    <th>Total</th>
    <th>Status</th>
    <th>Order Date</th>
</tr>

<?php while($o = $orders->fetch_assoc()) { ?>

<?php
$order_id = $o['order_id'];

// Fetch items for this order
$itemQuery = $conn->query("
    SELECT p.product_name, oi.quantity, oi.price
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $order_id
");
?>

<tr>
    <td><?php echo $o['order_id']; ?></td>
    <td><?php echo htmlspecialchars($o['customer_name']); ?></td>

    <td>
        <?php while($item = $itemQuery->fetch_assoc()) { ?>
            <?php echo $item['product_name']; ?> (x<?php echo $item['quantity']; ?>)<br>
        <?php } ?>
    </td>

    <td><?php echo $o['total']; ?></td>

    <td>
        <form action="update_order_status.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">
            <select name="status" onchange="this.form.submit()">
                <option value="Pending"   <?php if($o['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Accepted"  <?php if($o['status']=='Accepted') echo 'selected'; ?>>Accepted</option>
                <option value="Cancelled" <?php if($o['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
        </form>
    </td>

    <td><?php echo $o['created_at']; ?></td>
</tr>

<?php } ?>
</table>

</body>
</html>
