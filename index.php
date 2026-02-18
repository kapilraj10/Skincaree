<?php
session_start();

$logged_in = isset($_SESSION['user_id']);
$role      = $_SESSION['role'] ?? '';
$name      = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Skincaree - Personalized Skincare</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Segoe UI',sans-serif; background:#fff5f9; color:#333; }

/* ── Navbar ── */
nav {
    background:linear-gradient(135deg,#ff5c8a,#a855f7);
    display:flex; align-items:center; justify-content:space-between;
    padding:14px 30px; position:sticky; top:0; z-index:100;
    box-shadow:0 2px 10px rgba(0,0,0,0.15);
}
.nav-brand { color:white; font-size:22px; font-weight:700; text-decoration:none; }
.nav-brand span { font-weight:300; }
.nav-links { display:flex; gap:10px; align-items:center; }
.nav-links a {
    color:white; text-decoration:none; padding:8px 18px;
    border-radius:25px; font-size:14px; font-weight:600;
    transition:background 0.2s;
}
.nav-links a:hover  { background:rgba(255,255,255,0.2); }
.nav-links a.active { background:rgba(255,255,255,0.25); }
.nav-links a.btn-outline {
    border:2px solid white; padding:7px 16px;
}
.nav-links a.btn-solid {
    background:white; color:#ff5c8a; padding:7px 18px;
}
.nav-links a.btn-solid:hover { background:#ffe0ef; }

/* ── Hero ── */
.hero {
    background:linear-gradient(135deg,#ff9a9e,#fad0c4,#e0c3fc);
    text-align:center; padding:90px 20px 70px;
}
.hero h1 { font-size:48px; color:white; text-shadow:0 2px 10px rgba(0,0,0,0.15); margin-bottom:14px; }
.hero p  { font-size:18px; color:rgba(255,255,255,0.9); max-width:520px; margin:0 auto 32px; }
.hero-btns { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; }
.hero-btns a {
    padding:13px 32px; border-radius:30px; font-size:16px; font-weight:700;
    text-decoration:none; transition:0.3s;
}
.hero-btns .btn-primary { background:white; color:#ff5c8a; }
.hero-btns .btn-primary:hover { box-shadow:0 6px 20px rgba(0,0,0,0.2); transform:translateY(-2px); }
.hero-btns .btn-secondary { background:transparent; border:2px solid white; color:white; }
.hero-btns .btn-secondary:hover { background:rgba(255,255,255,0.15); transform:translateY(-2px); }

/* ── Features ── */
.features { max-width:1000px; margin:60px auto; padding:0 20px; text-align:center; }
.features h2 { font-size:28px; color:#a855f7; margin-bottom:40px; }
.cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:24px; }
.card {
    background:white; border-radius:16px; padding:30px 20px;
    box-shadow:0 4px 16px rgba(0,0,0,0.08); transition:0.3s;
}
.card:hover { transform:translateY(-6px); box-shadow:0 10px 28px rgba(0,0,0,0.12); }
.card .icon { font-size:40px; margin-bottom:12px; }
.card h3 { color:#ff5c8a; margin-bottom:8px; font-size:17px; }
.card p  { color:#777; font-size:14px; line-height:1.6; }

/* ── CTA ── */
.cta {
    background:linear-gradient(135deg,#a855f7,#ff5c8a);
    text-align:center; padding:60px 20px; color:white;
}
.cta h2 { font-size:30px; margin-bottom:12px; }
.cta p  { font-size:16px; opacity:.9; margin-bottom:28px; }
.cta a  {
    background:white; color:#ff5c8a; padding:14px 36px;
    border-radius:30px; font-weight:700; font-size:16px;
    text-decoration:none; transition:0.3s;
}
.cta a:hover { box-shadow:0 6px 20px rgba(0,0,0,0.2); transform:translateY(-2px); }

/* ── Footer ── */
footer { background:#2d2d2d; color:#aaa; text-align:center; padding:20px; font-size:13px; }
footer span { color:#ff5c8a; }
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <a class="nav-brand" href="index.php">🌸 Skin<span>caree</span></a>
    <div class="nav-links">
        <a href="index.php" class="active">Home</a>

        <?php if ($logged_in): ?>
            <?php if ($role === 'admin'): ?>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="logout.php" class="btn-outline">Logout</a>
            <?php else: ?>
                <a href="user_dashboard.php">Dashboard</a>
                <a href="cart.php">🛒 Cart</a>
                <a href="my_orders.php">My Orders</a>
                <a href="logout.php" class="btn-outline">Logout</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="user_login.php">Login</a>
            <a href="register.php" class="btn-solid">Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <h1>🌸 Skincaree</h1>
    <p>Discover skincare products personalized to your unique skin type — all in one place.</p>
    <div class="hero-btns">
        <?php if ($logged_in): ?>
            <a href="<?= $role === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php' ?>" class="btn-primary">
                Go to Dashboard →
            </a>
        <?php else: ?>
            <a href="register.php" class="btn-primary">Get Started Free</a>
            <a href="user_login.php" class="btn-secondary">Login</a>
        <?php endif; ?>
    </div>
</section>

<!-- Features -->
<section class="features">
    <h2>Why Choose Skincaree?</h2>
    <div class="cards">
        <div class="card">
            <div class="icon">🔬</div>
            <h3>Personalized</h3>
            <p>Products recommended based on your skin type — oily, dry, sensitive, and more.</p>
        </div>
        <div class="card">
            <div class="icon">🛒</div>
            <h3>Easy Shopping</h3>
            <p>Add to cart, buy now, and track your orders all from one simple dashboard.</p>
        </div>
        <div class="card">
            <div class="icon">🧴</div>
            <h3>Curated Products</h3>
            <p>Only high-quality skincare products selected by our skincare experts.</p>
        </div>
        <div class="card">
            <div class="icon">📦</div>
            <h3>Order Tracking</h3>
            <p>View and track all your past and current orders in real time.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<?php if (!$logged_in): ?>
<section class="cta">
    <h2>Ready to Start Your Skincare Journey?</h2>
    <p>Join thousands of users getting personalized skincare recommendations.</p>
    <a href="register.php">Create Your Free Account</a>
</section>
<?php endif; ?>

<!-- Footer -->
<footer>
    <p>&copy; <?= date('Y') ?> <span>Skincaree</span>. All rights reserved.</p>
</footer>

</body>
</html>
