<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$msg_type = "";

// Fetch full user data
$stmt = $conn->prepare("SELECT name, email, skin_type FROM users WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// ── Handle profile update ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_name      = trim($_POST['name']);
    $new_skin_type = trim($_POST['skin_type']);

    if (empty($new_name)) {
        $message  = "Name cannot be empty.";
        $msg_type = "error";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, skin_type=? WHERE user_id=?");
        $stmt->bind_param("ssi", $new_name, $new_skin_type, $user_id);
        if ($stmt->execute()) {
            $_SESSION['name']      = $new_name;
            $_SESSION['skin_type'] = $new_skin_type;
            $user['name']          = $new_name;
            $user['skin_type']     = $new_skin_type;
            $message  = "Profile updated successfully!";
            $msg_type = "success";
        } else {
            $message  = "Failed to update profile.";
            $msg_type = "error";
        }
    }
}

// ── Handle password change ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current  = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm  = $_POST['confirm_password'];

    // Fetch current hash
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()['password'];

    if (!password_verify($current, $hash)) {
        $message  = "Current password is incorrect.";
        $msg_type = "error";
    } elseif (strlen($new_pass) < 6) {
        $message  = "New password must be at least 6 characters.";
        $msg_type = "error";
    } elseif ($new_pass !== $confirm) {
        $message  = "New passwords do not match.";
        $msg_type = "error";
    } else {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
        $stmt->bind_param("si", $new_hash, $user_id);
        if ($stmt->execute()) {
            $message  = "Password changed successfully!";
            $msg_type = "success";
        } else {
            $message  = "Failed to change password.";
            $msg_type = "error";
        }
    }
}

// Order count
$order_res   = $conn->query("SELECT COUNT(*) AS c FROM orders WHERE user_id=$user_id");
$order_count = $order_res->fetch_assoc()['c'];

// Cart count
$cart_res   = $conn->query("SELECT COUNT(*) AS c FROM cart WHERE user_id=$user_id");
$cart_count = $cart_res->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile - Skincaree</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
body { background:linear-gradient(135deg,#ffe6f0,#f5e6ff); min-height:100vh; }

/* Navbar */
nav {
    background:linear-gradient(135deg,#ff5c8a,#a855f7);
    display:flex; align-items:center; justify-content:space-between;
    padding:14px 28px; position:sticky; top:0; z-index:100;
    box-shadow:0 2px 10px rgba(0,0,0,0.15);
}
.nav-brand { color:white; font-size:20px; font-weight:700; text-decoration:none; }
.nav-links  { display:flex; gap:10px; }
.nav-links a {
    color:white; text-decoration:none; padding:7px 16px;
    border-radius:20px; font-size:13px; font-weight:600; transition:0.2s;
}
.nav-links a:hover { background:rgba(255,255,255,0.2); }
.nav-links a.outline { border:2px solid white; padding:6px 14px; }

/* Layout */
.page { max-width:800px; margin:35px auto; padding:0 18px; }

/* Stats row */
.stats { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px; }
.stat-card {
    background:white; border-radius:14px; padding:20px;
    text-align:center; box-shadow:0 4px 14px rgba(0,0,0,0.08);
}
.stat-card .num { font-size:32px; font-weight:700; color:#ff5c8a; }
.stat-card .lbl { font-size:13px; color:#888; margin-top:4px; }

/* Cards */
.card {
    background:white; border-radius:16px; padding:28px;
    box-shadow:0 4px 18px rgba(0,0,0,0.08); margin-bottom:22px;
}
.card h3 { color:#a855f7; font-size:17px; margin-bottom:22px; padding-bottom:10px; border-bottom:2px solid #f0e6ff; }

/* Form */
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.form-group { margin-bottom:16px; }
.form-group label { display:block; font-weight:600; color:#555; font-size:13px; margin-bottom:6px; }
.form-group input, .form-group select {
    width:100%; padding:11px 14px; border:1.5px solid #e0e0e0;
    border-radius:10px; font-size:14px; outline:none; transition:0.2s;
    background:white;
}
.form-group input:focus, .form-group select:focus {
    border-color:#ff5c8a; box-shadow:0 0 0 3px rgba(255,92,138,0.12);
}
.form-group input[readonly] { background:#f9f9f9; color:#777; cursor:default; }

/* Avatar */
.avatar-row { display:flex; align-items:center; gap:20px; margin-bottom:24px; }
.avatar {
    width:72px; height:72px; border-radius:50%;
    background:linear-gradient(135deg,#ff5c8a,#a855f7);
    display:flex; align-items:center; justify-content:center;
    font-size:30px; color:white; font-weight:700; flex-shrink:0;
    box-shadow:0 4px 14px rgba(255,92,138,0.35);
}
.avatar-info h4 { font-size:18px; color:#333; }
.avatar-info p  { font-size:13px; color:#888; margin-top:3px; }
.skin-badge {
    display:inline-block; margin-top:6px; padding:3px 12px;
    border-radius:20px; font-size:12px; font-weight:600;
    background:#ffe0ef; color:#ff5c8a;
}

/* Button */
.btn {
    padding:11px 26px; border:none; border-radius:10px;
    font-size:14px; font-weight:700; cursor:pointer; transition:0.2s;
}
.btn-primary { background:linear-gradient(to right,#ff5c8a,#a855f7); color:white; }
.btn-primary:hover { opacity:0.88; transform:translateY(-1px); }

/* Alert */
.alert { padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px; font-weight:500; }
.alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
.alert.error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }

/* Password strength */
.strength-bar { height:5px; border-radius:3px; margin-top:6px; transition:0.3s; background:#eee; }
.strength-text { font-size:11px; margin-top:3px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <a class="nav-brand" href="index.php">🌸 Skincaree</a>
    <div class="nav-links">
        <a href="user_dashboard.php">Dashboard</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="my_orders.php">My Orders</a>
        <a href="logout.php" class="outline">Logout</a>
    </div>
</nav>

<div class="page">

    <!-- Alert -->
    <?php if ($message): ?>
        <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="num"><?= $order_count ?></div>
            <div class="lbl">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $cart_count ?></div>
            <div class="lbl">Items in Cart</div>
        </div>
        <div class="stat-card">
            <div class="num" style="text-transform:capitalize;font-size:20px;padding-top:6px">
                <?= htmlspecialchars($user['skin_type'] ?? 'N/A') ?>
            </div>
            <div class="lbl">Skin Type</div>
        </div>
    </div>

    <!-- Profile Info Card -->
    <div class="card">
        <div class="avatar-row">
            <div class="avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div class="avatar-info">
                <h4><?= htmlspecialchars($user['name']) ?></h4>
                <p><?= htmlspecialchars($user['email']) ?></p>
                <span class="skin-badge">🧴 <?= htmlspecialchars($user['skin_type']) ?> skin</span>
            </div>
        </div>

        <h3>✏️ Edit Profile</h3>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                </div>
            </div>
            <div class="form-group">
                <label>Skin Type</label>
                <select name="skin_type">
                    <?php
                    $skin_options = ['oily','dry','normal','sensitive','combination'];
                    foreach ($skin_options as $opt):
                        $sel = ($user['skin_type'] === $opt) ? 'selected' : '';
                    ?>
                    <option value="<?= $opt ?>" <?= $sel ?>><?= ucfirst($opt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary">💾 Save Changes</button>
        </form>
    </div>

    <!-- Change Password Card -->
    <div class="card">
        <h3>🔒 Change Password</h3>

        <form method="POST">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" placeholder="Enter current password" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" id="new_pass"
                           placeholder="Min. 6 characters" required oninput="checkStrength(this.value)">
                    <div class="strength-bar" id="strength-bar"></div>
                    <div class="strength-text" id="strength-text"></div>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" placeholder="Repeat new password" required>
                </div>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">🔑 Change Password</button>
        </form>
    </div>

</div>

<script>
function checkStrength(val) {
    const bar  = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { color:'#e74c3c', label:'Very Weak' },
        { color:'#e67e22', label:'Weak' },
        { color:'#f1c40f', label:'Fair' },
        { color:'#2ecc71', label:'Strong' },
        { color:'#27ae60', label:'Very Strong' },
    ];
    const lvl = levels[Math.min(score, 4)];
    bar.style.background = lvl.color;
    bar.style.width = ((score / 5) * 100) + '%';
    text.textContent = lvl.label;
    text.style.color = lvl.color;
}
</script>
</body>
</html>
