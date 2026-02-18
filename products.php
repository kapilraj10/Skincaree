<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    // Delete image file if exists
    $res = $conn->query("SELECT image FROM products WHERE product_id=$del_id");
    if ($res && $row = $res->fetch_assoc()) {
        if (!empty($row['image']) && file_exists(__DIR__ . '/images/' . $row['image'])) {
            unlink(__DIR__ . '/images/' . $row['image']);
        }
    }
    $conn->query("DELETE FROM products WHERE product_id=$del_id");
    header("Location: products.php?msg=deleted");
    exit();
}

$products = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products - Admin</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
body { background:linear-gradient(135deg,#ffe6f0,#fff0f5); min-height:100vh; }
header { background:linear-gradient(135deg,#6a5acd,#8a72f7); color:white; padding:20px 30px; display:flex; align-items:center; justify-content:space-between; }
header h1 { font-size:22px; }
.header-links { display:flex; gap:12px; }
.header-links a { color:white; text-decoration:none; font-weight:bold; background:rgba(255,255,255,0.2); padding:8px 16px; border-radius:8px; font-size:14px; }
.header-links a:hover { background:rgba(255,255,255,0.35); }
.header-links a.add-btn { background:#28a745; }
.header-links a.add-btn:hover { background:#218838; }
.container { max-width:1100px; margin:30px auto; padding:0 20px; }
.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; font-weight:500; background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
table { width:100%; border-collapse:collapse; background:white; border-radius:14px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.1); }
thead { background:linear-gradient(to right,#6a5acd,#8a72f7); color:white; }
th { padding:14px 16px; text-align:left; font-size:14px; }
td { padding:12px 16px; border-bottom:1px solid #f0f0f0; vertical-align:middle; font-size:14px; color:#333; }
tr:last-child td { border-bottom:none; }
tr:hover td { background:#fdf6ff; }
.product-img { width:60px; height:60px; object-fit:cover; border-radius:8px; border:1px solid #eee; }
.no-img { width:60px; height:60px; background:#f0f0f0; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:22px; }
.badge { padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600; }
.badge-all       { background:#e3f2fd; color:#1565c0; }
.badge-oily      { background:#fff3e0; color:#e65100; }
.badge-dry       { background:#e8f5e9; color:#2e7d32; }
.badge-normal    { background:#f3e5f5; color:#6a1b9a; }
.badge-sensitive { background:#fce4ec; color:#880e4f; }
.badge-combination { background:#e0f7fa; color:#006064; }
.btn-edit { background:linear-gradient(to right,#ffc107,#ffca28); color:#333; padding:6px 14px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600; }
.btn-edit:hover { opacity:0.85; }
.btn-delete { background:linear-gradient(to right,#e74c3c,#c0392b); color:white; padding:6px 14px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600; }
.btn-delete:hover { opacity:0.85; }
.actions { display:flex; gap:8px; }
.empty { text-align:center; padding:50px; color:#999; font-size:16px; }
</style>
</head>
<body>

<header>
    <h1>🛍️ Manage Products</h1>
    <div class="header-links">
        <a href="add_product.php" class="add-btn">➕ Add Product</a>
        <a href="admin_dashboard.php">← Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert">✅ Product deleted successfully.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price (Rs.)</th>
                <th>Skin Type</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($products && $products->num_rows > 0): ?>
            <?php while ($p = $products->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if (!empty($p['image']) && file_exists(__DIR__ . '/images/' . $p['image'])): ?>
                        <img src="images/<?= htmlspecialchars($p['image']) ?>" class="product-img" alt="">
                    <?php else: ?>
                        <div class="no-img">🧴</div>
                    <?php endif; ?>
                </td>
                <td>#<?= $p['product_id'] ?></td>
                <td><strong><?= htmlspecialchars($p['product_name']) ?></strong></td>
                <td>Rs. <?= number_format($p['price'], 2) ?></td>
                <td>
                    <?php
                    $skin = strtolower($p['skin_type_recommended']);
                    $first = explode(',', $skin)[0];
                    $class = in_array($first, ['all','oily','dry','normal','sensitive','combination']) ? $first : 'all';
                    ?>
                    <span class="badge badge-<?= $class ?>"><?= htmlspecialchars($p['skin_type_recommended']) ?></span>
                </td>
                <td><?= htmlspecialchars(substr($p['description'] ?? '', 0, 60)) ?><?= strlen($p['description'] ?? '') > 60 ? '…' : '' ?></td>
                <td>
                    <div class="actions">
                        <a href="edit_product.php?id=<?= $p['product_id'] ?>" class="btn-edit">✏️ Edit</a>
                        <a href="products.php?delete=<?= $p['product_id'] ?>" class="btn-delete"
                           onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="empty">No products found. <a href="add_product.php">Add one now →</a></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
