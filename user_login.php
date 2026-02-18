<?php
session_start();
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, name, password, role, skin_type FROM users WHERE email=? AND role='user' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['skin_type'] = $user['skin_type'];
            header("Location: user_dashboard.php");
            exit();
        } else {
            $message = "Invalid email or password";
        }
    } else {
        $message = "Invalid email or password";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Login - Skincaree</title>
<style>
/* --- (your exact CSS kept as given, no changes) --- */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}
body{
    min-height:100vh;
    background: linear-gradient(135deg,#ffd6e8,#e0c3fc,#c3f0ff);
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}
.glass-card{
    width:400px;
    padding:45px 35px;
    border-radius:25px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow:0 25px 45px rgba(0,0,0,0.15);
    border:1px solid rgba(255,255,255,0.3);
    text-align:center;
    z-index:1;
}
h2{
    color:#ff3d81;
    margin-bottom:25px;
    font-size:2em;
}
input{
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.6);
    background: rgba(255,255,255,0.55);
    outline:none;
    font-size:1em;
}
input:focus{
    border-color:#ff8fc7;
}
button{
    width:100%;
    padding:15px;
    margin-top:15px;
    border:none;
    border-radius:50px;
    font-size:1.1em;
    font-weight:bold;
    cursor:pointer;
    background: rgba(255,182,212,0.85);
    color:#2d2d2d;
    border:1px solid rgba(255,255,255,0.4);
    transition:0.35s;
}
button:hover{
    transform: translateY(-5px) scale(1.03);
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}
.message{
    color:#e63946;
    margin-bottom:15px;
    font-size:0.95em;
}
.links{
    margin-top:20px;
    font-size:0.95em;
}
.links a{
    color:#ff3d81;
    text-decoration:none;
    font-weight:500;
}
.links a:hover{
    text-decoration:underline;
}
.blob{
    position:absolute;
    width:240px;
    height:240px;
    background:rgba(255,255,255,0.35);
    border-radius:50%;
    filter: blur(60px);
    z-index:0;
}
.btn-primary {
    background: linear-gradient(135deg, #ffd0e8, #ffb9d6);
    color:#333;
    border-radius: 40px;
    font-weight:600;
    border: none;
}
.blob.one{ top:15%; left:10%; }
.blob.two{ bottom:15%; right:10%; }
@media(max-width:480px){
    .glass-card{ width:90%; }
}
</style>
</head>

<body>
<div class="blob one"></div>
<div class="blob two"></div>

<div class="glass-card">
    <h2>User Login</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>

        <div style="position:relative; margin-top:10px;">
            <input type="password" id="password" name="password" placeholder="Password" required style="width:100%; padding-right:45px;">
            <span id="togglePass" onclick="togglePassword()" style="
                position:absolute; right:12px; top:50%; transform:translateY(-50%);
                cursor:pointer; color:#444; font-size:1.1em; user-select:none;
            ">👁</span>
        </div>

        <button type="submit" name="login" class="btn-primary">Login</button>
    </form>

    <div class="links">
        <p>Don’t have an account? <a href="register.php">Register here</a></p>
        <p><a href="login.php">← Back to Login Options</a></p>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.getElementById("togglePass");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
