<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE product_id=$id");
if ($result->num_rows == 0) {
    die("Product not found.");
}
$product = $result->fetch_assoc();

$message = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $conn->real_escape_string(trim($_POST['product_name']));
    $price = floatval($_POST['price']);
    $skin  = $conn->real_escape_string($_POST['skin_type_recommended']);
    $desc  = $conn->real_escape_string(trim($_POST['description']));
    $image_name = $product['image']; // keep existing image by default

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg','image/jpg','image/png','image/webp','image/avif','image/gif'];
        $file_type = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($file_type, $allowed_types)) {
            $message = "Only JPG, PNG, WEBP, AVIF, GIF images are allowed.";
            $msg_type = "error";
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $message = "Image must be under 5MB.";
            $msg_type = "error";
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_image = uniqid('product_', true) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/images/' . $new_image)) {
                // Delete old image
                if (!empty($product['image']) && file_exists(__DIR__ . '/images/' . $product['image'])) {
                    unlink(__DIR__ . '/images/' . $product['image']);
                }
                $image_name = $new_image;
            } else {
                $message = "Failed to upload image.";
                $msg_type = "error";
            }
        }
    }

    if ($message === "") {
        $esc_image = $conn->real_escape_string($image_name);
        $sql = "UPDATE products SET
                    product_name='$name', price='$price',
                    skin_type_recommended='$skin', description='$desc', image='$esc_image'
                WHERE product_id=$id";
        if ($conn->query($sql)) {
            $message = "Product updated successfully!";
            $msg_type = "success";
            $product = $conn->query("SELECT * FROM products WHERE product_id=$id")->fetch_assoc();
        } else {
            $message = "Update failed: " . $conn->error;
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product - Admin</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
body { background:linear-gradient(135deg,#ffe6f0,#fff0f5); min-height:100vh; }
header { background:linear-gradient(135deg,#6a5acd,#8a72f7); color:white; padding:20px 30px; display:flex; align-items:center; justify-content:space-between; }
header h1 { font-size:22px; }
header a { color:white; text-decoration:none; font-weight:bold; background:rgba(255,255,255,0.2); padding:8px 16px; border-radius:8px; }
header a:hover { background:rgba(255,255,255,0.35); }
.container { max-width:650px; margin:40px auto; background:white; border-radius:18px; box-shadow:0 8px 25px rgba(0,0,0,0.12); padding:35px; }
h2 { color:#6a5acd; margin-bottom:25px; font-size:22px; }
.form-group { margin-bottom:18px; }
label { display:block; font-weight:600; color:#444; margin-bottom:6px; }
input[type=text], input[type=number], textarea, select {
    width:100%; padding:12px 14px; border:1.5px solid #ddd; border-radius:10px; font-size:15px; transition:0.3s; outline:none;
}
input:focus, textarea:focus, select:focus { border-color:#8a72f7; box-shadow:0 0 0 3px rgba(138,114,247,0.15); }
textarea { resize:vertical; min-height:100px; }
.current-img { width:100%; max-height:180px; object-fit:cover; border-radius:10px; border:2px solid #ddd; margin-bottom:10px; }
.upload-box { border:2px dashed #c5b8f8; border-radius:10px; padding:20px; text-align:center; cursor:pointer; color:#8a72f7; position:relative; transition:0.3s; }
.upload-box:hover { background:#f5f0ff; }
.upload-box input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.image-preview { margin-top:10px; display:none; }
.image-preview img { width:100%; max-height:200px; object-fit:cover; border-radius:10px; border:2px solid #ddd; }
.btn-submit { width:100%; padding:14px; background:linear-gradient(to right,#6a5acd,#8a72f7); color:white; font-size:16px; font-weight:bold; border:none; border-radius:10px; cursor:pointer; transition:0.3s; margin-top:10px; }
.btn-submit:hover { opacity:0.9; transform:translateY(-1px); }
.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; font-weight:500; }
.alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
.alert.error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
</style>
</head>
<body>

<header>
    <h1>✏️ Edit Product</h1>
    <a href="products.php">← Back to Products</a>
</header>

<div class="container">
    <h2><?= htmlspecialchars($product['product_name']) ?></h2>

    <?php if ($message): ?>
        <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Price (Rs.) *</label>
            <input type="number" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>
        </div>

        <div class="form-group">
            <label>Recommended Skin Type *</label>
            <select name="skin_type_recommended" required>
                <?php
                $skin_options = ['all'=>'All Skin Types','oily'=>'Oily','dry'=>'Dry','normal'=>'Normal',
                    'sensitive'=>'Sensitive','combination'=>'Combination',
                    'oily,combination'=>'Oily & Combination','dry,normal'=>'Dry & Normal',
                    'dry,sensitive'=>'Dry & Sensitive','sensitive,normal'=>'Sensitive & Normal'];
                foreach ($skin_options as $val => $label):
                    $sel = ($product['skin_type_recommended'] === $val) ? 'selected' : '';
                ?>
                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <?php if (!empty($product['image']) && file_exists(__DIR__ . '/images/' . $product['image'])): ?>
                <p style="font-size:13px;color:#888;margin-bottom:8px;">Current image:</p>
                <img src="images/<?= htmlspecialchars($product['image']) ?>" class="current-img" alt="Current">
            <?php endif; ?>
            <div class="upload-box">
                <input type="file" name="image" accept="image/*" onchange="previewImage(this)">
                <span>📷 Click to upload a new image (replaces current)</span>
            </div>
            <div class="image-preview" id="previewBox">
                <img id="previewImg" src="" alt="Preview">
            </div>
        </div>

        <button type="submit" class="btn-submit">💾 Update Product</button>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewBox').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
