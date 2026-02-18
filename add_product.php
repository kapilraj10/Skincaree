<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($conn->real_escape_string($_POST['product_name']));
    $desc  = trim($conn->real_escape_string($_POST['description']));
    $price = floatval($_POST['price']);
    $skin  = $conn->real_escape_string($_POST['skin_type_recommended']);
    $image_name = "";

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/avif', 'image/gif'];
        $file_type = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($file_type, $allowed_types)) {
            $message = "Only JPG, PNG, WEBP, AVIF, GIF images are allowed.";
            $msg_type = "error";
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $message = "Image must be under 5MB.";
            $msg_type = "error";
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('product_', true) . '.' . $ext;
            $upload_path = __DIR__ . '/images/' . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $message = "Failed to upload image.";
                $msg_type = "error";
                $image_name = "";
            }
        }
    }

    if ($message === "") {
        $sql = "INSERT INTO products (product_name, description, price, skin_type_recommended, image)
                VALUES ('$name', '$desc', '$price', '$skin', '$image_name')";
        if ($conn->query($sql)) {
            $message = "Product added successfully!";
            $msg_type = "success";
        } else {
            $message = "Failed to add product: " . $conn->error;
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
<title>Add Product - Admin</title>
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
    width:100%; padding:12px 14px; border:1.5px solid #ddd; border-radius:10px;
    font-size:15px; transition:0.3s; outline:none;
}
input:focus, textarea:focus, select:focus { border-color:#8a72f7; box-shadow:0 0 0 3px rgba(138,114,247,0.15); }
textarea { resize:vertical; min-height:100px; }
.image-preview { margin-top:10px; display:none; }
.image-preview img { width:100%; max-height:200px; object-fit:cover; border-radius:10px; border:2px solid #ddd; }
.upload-box { border:2px dashed #c5b8f8; border-radius:10px; padding:20px; text-align:center; cursor:pointer; color:#8a72f7; position:relative; transition:0.3s; }
.upload-box:hover { background:#f5f0ff; }
.upload-box input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.upload-box span { font-size:14px; }
.btn-submit { width:100%; padding:14px; background:linear-gradient(to right,#6a5acd,#8a72f7); color:white; font-size:16px; font-weight:bold; border:none; border-radius:10px; cursor:pointer; transition:0.3s; margin-top:10px; }
.btn-submit:hover { opacity:0.9; transform:translateY(-1px); }
.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; font-weight:500; }
.alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
.alert.error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
</style>
</head>
<body>

<header>
    <h1>➕ Add New Product</h1>
    <a href="products.php">← Back to Products</a>
</header>

<div class="container">
    <h2>Product Details</h2>

    <?php if ($message): ?>
        <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="product_name" placeholder="e.g. Vitamin C Serum" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Describe the product..."></textarea>
        </div>

        <div class="form-group">
            <label>Price (Rs.) *</label>
            <input type="number" name="price" step="0.01" min="0" placeholder="e.g. 1500" required>
        </div>

        <div class="form-group">
            <label>Recommended Skin Type *</label>
            <select name="skin_type_recommended" required>
                <option value="">-- Select Skin Type --</option>
                <option value="all">All Skin Types</option>
                <option value="oily">Oily</option>
                <option value="dry">Dry</option>
                <option value="normal">Normal</option>
                <option value="sensitive">Sensitive</option>
                <option value="combination">Combination</option>
                <option value="oily,combination">Oily & Combination</option>
                <option value="dry,normal">Dry & Normal</option>
                <option value="dry,sensitive">Dry & Sensitive</option>
                <option value="sensitive,normal">Sensitive & Normal</option>
            </select>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <div class="upload-box" id="uploadBox">
                <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(this)">
                <span id="uploadLabel">📷 Click to upload image (JPG, PNG, WEBP — max 5MB)</span>
            </div>
            <div class="image-preview" id="previewBox">
                <img id="previewImg" src="" alt="Preview">
            </div>
        </div>

        <button type="submit" class="btn-submit">✅ Add Product</button>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewBox').style.display = 'block';
            document.getElementById('uploadLabel').textContent = input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
