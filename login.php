<?php
session_start();
if (isset($_SESSION['success_message'])) {
    echo "<script>alert('" . addslashes($_SESSION['success_message']) . "');</script>";
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Skincaree</title>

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
    position:relative;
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
    position:relative;
    z-index:1;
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

.btn {
    display: block;
    width: 220px;
    padding: 15px;
    margin: 12px auto;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    border-radius: 30px;
    text-decoration: none;
    color: #2d2d2d;
    border: 1px solid rgba(255,255,255,0.4);
    transition: 0.35s;
}

.btn-pink {
    background: linear-gradient(135deg, #ffd0e8, #ffb9d6);
}


.btn:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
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

.blob{
    position:absolute;
    width:220px;
    height:220px;
    background:rgba(255,255,255,0.35);
    border-radius:50%;
    filter: blur(60px);
    z-index:0;
}

.blob.one{
    top:10%;
    left:15%;
}

.blob.two{
    bottom:15%;
    right:10%;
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
    <h1>Skincaree</h1>
    <p class="subtitle">Choose your login type</p>

    <a href="user_login.php" class="btn btn-pink">Login as User</a>
    <a href="admin_login.php" class="btn btn-pink">Login as Admin</a>

    <div class="links">
        <p><a href="index.php">← Back to Home</a></p>
        <p>New here? <a href="register.php">Create Account</a></p>
    </div>
</div>

</body>
</html>
