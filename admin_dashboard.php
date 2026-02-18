<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #ffe6f0, #fff0f5);
    display:flex;
    flex-direction:column;
    align-items:center;
}
header {
    width:100%;
    background: linear-gradient(135deg, #6a5acd, #8a72f7);
    color:white;
    text-align:center;
    padding:20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
h1 {
    margin: 0;
}
.cards {
    display:flex;
    gap:20px;
    margin-top:40px;
}
.card {
    background:white;
    padding:20px 30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
    transition:0.3s;
}
.card:hover {
    transform:translateY(-4px);
}
.card a {
    text-decoration:none;
    font-size:18px;
    color:#6a5acd;
    font-weight:bold;
}
</style>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></p>
</header>

<div class="cards">
    <div class="card"><a href="users.php">👥 Manage Users</a></div>
    <div class="card"><a href="products.php">🛍️ Manage Products</a></div>
    <div class="card"><a href="orders.php">📦 View Orders</a></div>
    <div class="card"><a href="profile.php">�� Manage Profile</a></div>
    <div class="card"><a href="logout.php">🚪 Logout</a></div>
</div>

</body>
</html>
