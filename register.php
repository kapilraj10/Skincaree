<?php
session_start();
include 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

    $name      = trim($_POST['name']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $skin_type = $_POST['skin_type'];

    if ($name === "" || $email === "" || $password === "" || $skin_type === "") {
        $message = "All fields are required";
    } else {

        $check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, skin_type)
                VALUES (?, ?, ?, 'user', ?)
            ");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $skin_type);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed. Try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Skincaree</title>

<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }

body{
    min-height:100vh;
    background: linear-gradient(135deg,#ffd6e8,#e0c3fc,#c3f0ff);
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.glass-card{
    width:420px;
    padding:45px 35px;
    border-radius:25px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(18px);
    border:1px solid rgba(255,255,255,0.3);
    text-align:center;
    box-shadow:0 25px 45px rgba(0,0,0,0.15);
}

h2{ color:#ff3d81; margin-bottom:25px; font-size:2em; }

input, select{
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.6);
    background: rgba(255,255,255,0.55);
    outline:none;
    font-size:1em;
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
    background: rgba(255,193,217,0.7);
    color:#2d2d2d;
    border:1px solid rgba(255,255,255,0.4);
    transition:0.35s;
}

button:hover{
    transform: translateY(-5px) scale(1.03);
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

.login-btn{
    display:block;
    background:#ff3d81;
    color:white;
    margin-top:15px;
    padding:12px;
    border-radius:50px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
}

.login-btn:hover{
    background:#d72969;
}

.message{ color:#e63946; margin-bottom:15px; font-size:0.95em; }

.blob{
    position:absolute;
    width:240px;
    height:240px;
    background:rgba(255,255,255,0.35);
    border-radius:50%;
    filter: blur(60px);
}
.blob.one{ top:10%; left:15%; }
.blob.two{ bottom:15%; right:10%; }

@media(max-width:480px){ .glass-card{ width:90%; } }
</style>
</head>

<body>

<div class="blob one"></div>
<div class="blob two"></div>

<div class="glass-card">
    <h2>Create Account</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>

        <select name="skin_type" required>
            <option value="">Select Skin Type</option>
            <option value="normal">Normal</option>
            <option value="dry">Dry</option>
            <option value="oily">Oily</option>
            <option value="combination">Combination</option>
            <option value="sensitive">Sensitive</option>
        </select>

        <input type="email" name="email" placeholder="Email Address" required>

        <div style="position:relative; margin-top:10px;">
            <input type="password" id="password" name="password" placeholder="Password" required style="width:100%; padding-right:45px;">
            <span id="togglePass" onclick="togglePassword()" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; font-size:1.1em;">👁</span>
        </div>

        <button type="submit" name="register">Register</button>
    </form>

    <a href="login.php" class="login-btn">Login Here</a>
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

</body>
</html>
