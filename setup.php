<?php

// ── DB credentials ──────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'skincare_user');
define('DB_PASS', 'skincare123');
define('DB_NAME', 'skincaree_db');

$steps = [];

function ok($msg)  { return ['status'=>'ok',   'msg'=>$msg]; }
function err($msg) { return ['status'=>'error', 'msg'=>$msg]; }
function info($msg){ return ['status'=>'info',  'msg'=>$msg]; }

// ── 1. Connect WITHOUT selecting a database first ────────────
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("<h2 style='color:red;font-family:sans-serif'> Cannot connect to MySQL: "
        . htmlspecialchars($conn->connect_error)
        . "<br><small>Make sure DB_USER and DB_PASS are correct in setup.php</small></h2>");
}

// ── 2. Create database ───────────────────────────────────────
if ($conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    $steps[] = ok("Database <b>" . DB_NAME . "</b> created / already exists");
} else {
    $steps[] = err("Failed to create database: " . $conn->error);
}
$conn->select_db(DB_NAME);

// ── 3. Create tables ─────────────────────────────────────────
$tables = [];

$tables['users'] = "CREATE TABLE IF NOT EXISTS users (
    user_id    INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('user','admin') DEFAULT 'user',
    skin_type  VARCHAR(50)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

$tables['products'] = "CREATE TABLE IF NOT EXISTS products (
    product_id            INT AUTO_INCREMENT PRIMARY KEY,
    product_name          VARCHAR(150) NOT NULL,
    description           TEXT,
    price                 DECIMAL(10,2) NOT NULL,
    image                 VARCHAR(255),
    skin_type_recommended VARCHAR(100),
    created_at            TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

$tables['cart'] = "CREATE TABLE IF NOT EXISTS cart (
    cart_id    INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(user_id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB";

$tables['orders'] = "CREATE TABLE IF NOT EXISTS orders (
    order_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    total      DECIMAL(10,2) NOT NULL,
    status     ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB";

$tables['order_items'] = "CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    product_id    INT NOT NULL,
    quantity      INT NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)    REFERENCES orders(order_id)      ON DELETE CASCADE,
    FOREIGN KEY (product_id)  REFERENCES products(product_id)  ON DELETE CASCADE
) ENGINE=InnoDB";

foreach ($tables as $tname => $sql) {
    if ($conn->query($sql)) {
        $steps[] = ok("Table <b>$tname</b> created / already exists");
    } else {
        $steps[] = err("Failed to create table <b>$tname</b>: " . $conn->error);
    }
}

// ── 4. Create view ───────────────────────────────────────────
$view_sql = "CREATE OR REPLACE VIEW view_products AS
    SELECT product_id, product_name, description, price,
           skin_type_recommended, image, created_at
    FROM products";
if ($conn->query($view_sql)) {
    $steps[] = ok("View <b>view_products</b> created / replaced");
} else {
    $steps[] = err("Failed to create view: " . $conn->error);
}

// ── 5. Seed admin user (only if no admin exists) ─────────────
$r = $conn->query("SELECT user_id FROM users WHERE role='admin' LIMIT 1");
if ($r && $r->num_rows === 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role,skin_type) VALUES (?,?,?,'admin','normal')");
    $stmt->bind_param("sss", ...['Administrator','admin@gmail.com',$hash]);
    if ($stmt->execute()) {
        $steps[] = ok("Admin user seeded → <b>admin@gmail.com</b> / password: <b>admin123</b>");
    } else {
        $steps[] = err("Failed to seed admin: " . $stmt->error);
    }
} else {
    $steps[] = info("Admin user already exists — skipped");
}

// ── 6. Seed sample products (only if products table is empty) ─
$r = $conn->query("SELECT COUNT(*) AS c FROM products");
$count = $r->fetch_assoc()['c'];
if ($count == 0) {
    $sample_products = [
        ['Hydrating Moisturizer', 'Deep hydration for dry skin',          34.99, 'dry,normal'],
        ['Oil-Control Gel',       'Lightweight gel for oily skin',         29.99, 'oily,combination'],
        ['Vitamin C Serum',       'Brightening serum for all skin types',  49.99, 'all'],
        ['Gentle Cleanser',       'Daily cleanser for sensitive skin',     24.99, 'all'],
        ['Soothing Toner',        'Calming toner for sensitive skin',      19.99, 'sensitive,normal'],
        ['Anti-Aging Cream',      'Reduces fine lines and wrinkles',       59.99, 'dry,normal'],
        ['Sunscreen SPF 50',      'Broad spectrum sun protection',         27.99, 'all'],
        ['Exfoliating Scrub',     'Removes dead skin cells gently',        22.99, 'oily,combination'],
        ['Eye Serum',             'Reduces puffiness and dark circles',    44.99, 'all'],
        ['Rose Hip Oil',          'Natural oil for glowing skin',          39.99, 'dry,sensitive'],
    ];
    $stmt = $conn->prepare("INSERT INTO products (product_name,description,price,skin_type_recommended) VALUES (?,?,?,?)");
    $inserted = 0;
    foreach ($sample_products as $p) {
        $stmt->bind_param("ssds", $p[0], $p[1], $p[2], $p[3]);
        if ($stmt->execute()) $inserted++;
    }
    $steps[] = ok("$inserted sample products inserted into <b>products</b> table");
} else {
    $steps[] = info("Products table already has $count record(s) — seeding skipped");
}

// ── 7. Create images folder ───────────────────────────────────
$img_dir = __DIR__ . '/images';
if (!is_dir($img_dir)) {
    if (mkdir($img_dir, 0755, true)) {
        $steps[] = ok("Folder <b>images/</b> created");
    } else {
        $steps[] = err("Failed to create <b>images/</b> folder — create it manually and give write permission to www-data");
    }
} else {
    $steps[] = info("Folder <b>images/</b> already exists");
}

// Check write permission
if (is_writable($img_dir)) {
    $steps[] = ok("Folder <b>images/</b> is writable by web server ✓");
} else {
    $steps[] = err("Folder <b>images/</b> is NOT writable — run: <code>sudo chown www-data:www-data " . $img_dir . "</code>");
}

$conn->close();

// ── Count results ─────────────────────────────────────────────
$ok_count  = count(array_filter($steps, fn($s) => $s['status'] === 'ok'));
$err_count = count(array_filter($steps, fn($s) => $s['status'] === 'error'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Skincaree - Setup</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:linear-gradient(135deg,#ffe6f0,#f0e6ff);min-height:100vh;padding:40px 20px;}
.wrap{max-width:700px;margin:0 auto;}
.header{background:linear-gradient(135deg,#6a5acd,#ff5c8a);color:white;padding:30px;border-radius:18px 18px 0 0;text-align:center;}
.header h1{font-size:26px;margin-bottom:6px;}
.header p{opacity:.85;font-size:14px;}
.body{background:white;border-radius:0 0 18px 18px;padding:30px;box-shadow:0 10px 30px rgba(0,0,0,.12);}
.summary{display:flex;gap:15px;margin-bottom:25px;}
.sum-box{flex:1;padding:16px;border-radius:12px;text-align:center;font-weight:700;font-size:22px;}
.sum-ok {background:#d4edda;color:#155724;}
.sum-err{background:#f8d7da;color:#721c24;}
.sum-info{background:#e8f4fd;color:#0c5460;font-size:14px;font-weight:500;display:flex;align-items:center;justify-content:center;}
.step{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #f5f5f5;}
.step:last-child{border-bottom:none;}
.icon{font-size:18px;margin-top:1px;flex-shrink:0;}
.step-msg{font-size:14px;color:#333;line-height:1.5;}
.step-msg b{color:#222;}
.step-msg code{background:#f4f4f4;padding:2px 6px;border-radius:4px;font-size:13px;}
.banner{padding:16px 20px;border-radius:12px;text-align:center;font-weight:600;font-size:15px;margin-top:25px;}
.banner.success{background:#d4edda;color:#155724;}
.banner.fail{background:#f8d7da;color:#721c24;}
.links{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;}
.links a{flex:1;padding:13px;border-radius:10px;text-align:center;text-decoration:none;font-weight:bold;font-size:14px;transition:.2s;}
.links a:hover{opacity:.85;transform:translateY(-1px);}
.btn-home{background:linear-gradient(to right,#ff5c8a,#ff8fc7);color:white;}
.btn-admin{background:linear-gradient(to right,#6a5acd,#8a72f7);color:white;}
.btn-login{background:linear-gradient(to right,#28a745,#20c997);color:white;}
.warn{background:#fff3cd;color:#856404;border:1px solid #ffc107;padding:12px 16px;border-radius:10px;font-size:13px;margin-top:15px;}
</style>
</head>
<body>
<div class="wrap">

  <div class="header">
    <h1> Skincaree Setup</h1>
    <p>One-time automatic database & folder setup</p>
  </div>

  <div class="body">

    <div class="summary">
      <div class="sum-box sum-ok"> <?= $ok_count ?><br><span style="font-size:13px;font-weight:500">Passed</span></div>
      <div class="sum-box sum-err"> <?= $err_count ?><br><span style="font-size:13px;font-weight:500">Failed</span></div>
      <div class="sum-box sum-info">Database: <b style="margin-left:6px"><?= DB_NAME ?></b></div>
    </div>

    <?php foreach ($steps as $s): ?>
    <div class="step">
      <span class="icon">
        <?= $s['status'] === 'ok' ? '' : ($s['status'] === 'error' ? '❌' : '') ?>
      </span>
      <span class="step-msg"><?= $s['msg'] ?></span>
    </div>
    <?php endforeach; ?>

    <?php if ($err_count === 0): ?>
    <div class="banner success"> Setup complete! Your application is ready to use.</div>
    <?php else: ?>
    <div class="banner fail"> Setup finished with <?= $err_count ?> error(s). Fix them and re-run this page.</div>
    <?php endif; ?>

    <div class="warn">
       <strong>Security Notice:</strong> Delete or rename <code>setup.php</code> after setup is complete to prevent unauthorized access.
    </div>

    <div class="links">
      <a href="index.php" class="links btn-home btn-home"> Go to Homepage</a>
      <a href="user_login.php" class="links btn-login"> User Login</a>
      <a href="admin_login.php" class="links btn-admin"> Admin Login</a>
    </div>

  </div>
</div>
</body>
</html>
