<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$stmt = $conn->prepare("
    SELECT c.product_id, c.quantity, p.price
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Your cart is empty.");
}

$items = [];
$total = 0;

while($row = $result->fetch_assoc()){
    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

$conn->begin_transaction();

try {

    // Insert order
    $order_stmt = $conn->prepare("
        INSERT INTO orders (user_id, total_amount, status)
        VALUES (?, ?, 'pending')
    ");
    $order_stmt->bind_param("id", $user_id, $total);
    $order_stmt->execute();

    $order_id = $order_stmt->insert_id;

    // Insert order items (INCLUDING price)
    $oi = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach($items as $item){
        $oi->bind_param(
            "iiid",
            $order_id,
            $item['product_id'],
            $item['quantity'],
            $item['price']
        );
        $oi->execute();
    }

    // Clear cart ONLY if everything succeeded
    $delete = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $delete->bind_param("i", $user_id);
    $delete->execute();

    $conn->commit();

    header("Location: my_orders.php?success=1");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    die("Checkout failed: " . $e->getMessage());
}
