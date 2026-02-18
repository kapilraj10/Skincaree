<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

if(isset($_POST['add_to_cart'])){
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);

    
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows === 0){
        die("Product not found!");
    }

    $check = $conn->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $check_res = $check->get_result();

    if($check_res->num_rows > 0){
       
        $update = $conn->prepare("UPDATE cart SET quantity=quantity+1 WHERE user_id=? AND product_id=?");
        $update->bind_param("ii", $user_id, $product_id);
        $update->execute();
    } else {
      
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,1)");
        $insert->bind_param("ii", $user_id, $product_id);
        $insert->execute();
    }

    header("Location: user_dashboard.php");
    exit();
}
?>