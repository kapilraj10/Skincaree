<?php
session_start();


$host = "localhost";
$user = "skincare_user";
$pass = "skincare123";
$db   = "skincaree_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT user_id, name, password, role 
            FROM users 
            WHERE email = ? AND role = 'admin' 
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($password === "easy123") {
            // Login success
            $_SESSION["user_id"] = $admin["user_id"];
            $_SESSION["name"]    = $admin["name"];
            $_SESSION["role"]    = "admin";

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Admin not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Skincaree</title>

<style>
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
    position: relative;
}


.blob{
    position:absolute;
    width:220px;
    height:220px;
    background:rgba(255,255,255,0.35);
    border-radius:50%;
    filter: blur(60px);
    z-index:-1;
}
.blob.one{
    top:10%;
    left:15%;
}
.blob.two{
    bottom:15%;
    right:10%;
}

.glass-card{
    width:420px;
    padding:45px 35px;
    border-radius:25px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow: 0 25px 45px rgba(0,0,0,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    text-align:center;
}


h1{
    color:#ff3d81;
    margin-bottom:10px;
    font-size:2.4em;
}

.subtitle{
    color:#444;
    margin-bottom:30px;
    font-size:1.1em;
}


input{
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:50px;
    border:none;
    outline:none;
    font-size:1em;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.6);
}

button{
    width:100%;
    padding:16px;
    margin:18px 0;
    border-radius:50px;
    border:none;
    font-weight:bold;
    font-size:1.2em;
    cursor:pointer;
    background: rgba(255,193,217,0.6);
    color:#2d2d2d;
    transition:0.35s;
}

button:hover{
    transform: translateY(-6px) scale(1.03);
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

.error{
    color:red;
    margin-bottom:15px;
}


.links{
    margin-top:25px;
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

.admin-note{
    margin-top:15px;
    font-size:0.85em;
    color:#333;
    opacity:0.8;
}

@media(max-width:480px){
    .glass-card{
        width:90%;
    }
}
</style>
</head>

<body>

<div class="blob one"></div>
<div class="blob two"></div>

<div class="glass-card">
    <h1>Admin Login</h1>
    <p class="subtitle">Enter your credentials</p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

        <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        
<div style="position:relative; margin-top:10px;">
    <input type="password" id="password" name="password" placeholder="Password" required style="width:100%; padding-right:45px;">
    
    <span id="togglePass" onclick="togglePassword()" style="
        position:absolute; 
        right:12px; 
        top:50%; 
        transform:translateY(-50%); 
        cursor:pointer;
        color:#444;
        font-size:1.1em;
        user-select:none;
    ">👁</span>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.getElementById("togglePass");

    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "👁‍🗨";
    } else {
        input.type = "password";
        icon.textContent = "👁";
    }
}
</script>
        <button type="submit">Login</button>
    </form>

    <div class="admin-note">
        
    </div>

    <div class="links">
        <p><a href="index.php">← Back to Home</a></p>
        <p>New here? <a href="register.php">Create Account</a></p>
    </div>
</div>

</body>
</html>