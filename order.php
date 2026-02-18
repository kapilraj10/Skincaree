<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info for order
$user_res = $conn->query("SELECT name, email FROM users WHERE user_id=$user_id");
$user = $user_res->fetch_assoc();

// Handle order submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $contact_no = trim($_POST['contact_no'] ?? '');

    if(isset($_POST['buy_now'])){
        // Buy single product
        $product_id = intval($_POST['product_id']);
        $product_res = $conn->query("SELECT * FROM products WHERE product_id=$product_id");
        $product = $product_res->fetch_assoc();

        $total = $product['price'];

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, created_at) VALUES (?,?,?,NOW())");
        $status = "Pending";
        $stmt->bind_param("ids", $user_id, $total, $status);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert order items (including price)
        $quantity = 1;
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        $stmt2->bind_param("iiid", $order_id, $product_id, $quantity, $total);
        $stmt2->execute();

    } elseif(isset($_POST['buy_all'])){
        // Buy all cart items
        $cart_res = $conn->query("SELECT * FROM cart WHERE user_id=$user_id");
        $total = 0;
        $cart_items = [];
        while($item = $cart_res->fetch_assoc()){
            $prod = $conn->query("SELECT * FROM products WHERE product_id=".$item['product_id'])->fetch_assoc();
            $item['unit_price'] = $prod['price'];
            $total += $prod['price'] * $item['quantity'];
            $cart_items[] = $item;
        }

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, created_at) VALUES (?,?,?,NOW())");
        $status = "Pending";
        $stmt->bind_param("ids", $user_id, $total, $status);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert order items (including price)
        foreach($cart_items as $item){
            $item_price = $item['unit_price'] * $item['quantity'];
            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
            $stmt2->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item_price);
            $stmt2->execute();
        }

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id=$user_id");
    }

    echo "<script>alert('Order placed successfully!'); window.location='my_orders.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Order</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:'Segoe UI',sans-serif;background:#ffe6f0;margin:0;padding:0;}
.container{max-width:500px;margin:50px auto;background:white;padding:30px;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
input{width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ddd;}
button{width:100%;padding:14px;background:linear-gradient(to right,#6a11cb,#2575fc);border:none;color:white;font-size:16px;border-radius:8px;cursor:pointer;}
button:hover{opacity:0.9;}
</style>
</head>
<body>

<div class="container">
<h2>Confirm Order</h2>
<p>Name: <?= htmlspecialchars($user['name']) ?></p>
<p>Email: <?= htmlspecialchars($user['email']) ?></p>

<form method="post">
    <input type="hidden" name="product_id" value="<?= htmlspecialchars($_GET['product_id'] ?? '') ?>">
    <input type="text" name="contact_no" placeholder="Contact Number" required>
    <button type="submit" name="<?= isset($_GET['product_id']) ? 'buy_now' : 'buy_all' ?>">Place Order</button>
</form>
</div>

</body>
</html>
