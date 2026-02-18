<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<style>
body {
    background: linear-gradient(135deg, #ffe6f0, #fff0f5);
    font-family:'Segoe UI', sans-serif;
    margin:0;
}
header {
    background: linear-gradient(135deg, #6a5acd, #8a72f7);
    color:white;
    padding:15px;
    text-align:center;
}
a.back {
    text-decoration:none;
    background:white;
    color:#6a5acd;
    padding:8px 14px;
    border-radius:8px;
    margin-left:15px;
}
table {
    width:90%;
    margin:30px auto;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
th {
    background:#6a5acd;
    color:white;
    padding:12px;
}
td {
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}
</style>
</head>
<body>

<header>
    <h2>All Users</h2>
    <a class="back" href="admin_dashboard.php">← Back</a>
</header>

<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Skin</th><th>Date</th>
</tr>
<?php
$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
while($u = $users->fetch_assoc()) {
    echo "<tr>
        <td>{$u['user_id']}</td>
        <td>{$u['name']}</td>
        <td>{$u['email']}</td>
        <td>{$u['role']}</td>
        <td>{$u['skin_type']}</td>
        <td>{$u['created_at']}</td>
    </tr>";
}
?>
</table>
</body>
</html>
