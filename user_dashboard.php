<?php
session_start();
include 'config.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: user_login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_skin = strtolower(trim($_SESSION['skin_type'] ?? 'all'));


// Fetch products from DB filtered by user's skin type or 'all'
$skin_escaped = $conn->real_escape_string($user_skin);
$sql = "SELECT * FROM products WHERE "
      . "FIND_IN_SET('all', REPLACE(skin_type_recommended, ' ', '')) "
      . "OR FIND_IN_SET('$skin_escaped', REPLACE(skin_type_recommended, ' ', '')) "
      . "ORDER BY product_id DESC";
$result = $conn->query($sql);
$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}


$cart_count = 0;
$res = $conn->query("SELECT COUNT(*) AS count FROM cart WHERE user_id=$user_id");
if($res){
    $cart_count = $res->fetch_assoc()['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard - Skincaree</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#ffe6f0;}
header{background:linear-gradient(135deg,#ff8fc7,#ff5c8a);color:white;padding:25px;text-align:center;border-radius:0 0 18px 18px;position:relative;}
header h1{margin:0;}
.top-links{position:absolute;top:25px;right:20px;}
.top-links a{color:white;text-decoration:none;font-weight:bold;margin-left:15px;}
.top-links a:hover{text-decoration:underline;color:#fff200;}
.cart-badge{background:red;padding:2px 6px;border-radius:50%;font-size:12px;}
.container{max-width:1200px;margin:25px auto;padding:0 20px;}
h2{color:#ff2575;margin-bottom:20px;}
.products{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px;}
.card{background:white;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,0.12);overflow:hidden;text-align:center;transition:.3s;}
.card:hover{transform:translateY(-8px);box-shadow:0 15px 30px rgba(0,0,0,0.2);}
.card img{width:100%;height:220px;object-fit:cover;}
.card h3{color:#ff2575;margin:15px 0 5px;}
.card p{color:#555;margin:5px 0;}
.card form{margin-bottom:10px;}
.btn{padding:10px 18px;border:none;border-radius:8px;cursor:pointer;font-weight:bold;transition:.3s;}

.add-cart{
    background:linear-gradient(to right,#ff5c8a,#ff8fc7);
    color:#fff;
    backdrop-filter:blur(5px);
    border:1px solid rgba(255,255,255,0.3);
}
.buy-now{
    background:linear-gradient(to right,#6a11cb,#2575fc);
    color:#fff;
    backdrop-filter:blur(5px);
    border:1px solid rgba(255,255,255,0.3);
    margin-left:5px;
}
.btn:hover{transform:scale(1.05);}
</style>
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($user_name) ?></h1>
    <div class="top-links">
        <a href="cart.php">Cart <span class="cart-badge"><?= $cart_count ?></span></a>
        <a href="my_orders.php">My Orders</a>
        <a href="user_profile.php">Manage Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
<h2>Products Recommended for <span style="color:#ff5c8a;text-transform:capitalize;"><?= htmlspecialchars($user_skin) ?></span> Skin</h2>
<div class="products">
<?php foreach($products as $p): ?>
<div class="card">
    <?php
    $img_path = !empty($p['image']) && file_exists(__DIR__.'/images/'.$p['image'])
        ? 'images/'.htmlspecialchars($p['image'])
        : 'images/default.png';
    ?>
    <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" onerror="this.src='https://placehold.co/300x220/ffd6e8/ff2575?text=No+Image'">
    <h3><?= htmlspecialchars($p['product_name']) ?></h3>
    <p>Skin Type: <?= htmlspecialchars($p['skin_type_recommended']) ?></p>
    <p><b><?= number_format($p['price']) ?> Rs.</b></p>

    
    <form method="post" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
        <button class="btn add-cart" type="submit" name="add_to_cart">Add to Cart</button>
    </form>


    <form method="post" action="order.php">
        <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
        <button class="btn buy-now" type="submit" name="buy_now">Buy Now</button>
    </form>
</div>
<?php endforeach; ?>
</div>
</div>
</body>
</html>