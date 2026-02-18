<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "skincare_user", "skincare123", "skincaree_db");
if ($conn->connect_error) die("DB Connection Error");

if (isset($_POST['toggle_role'])) {
    $id = (int)$_POST['user_id'];

    if ($id !== $_SESSION['user_id']) {
       
        $roleResult = $conn->query("SELECT role FROM users WHERE user_id=$id");
        $r = $roleResult->fetch_assoc();
        if ($r['role'] === 'admin') {
    $newRole = 'user';
} else {

    header("Location: manage_users.php");
    exit();
}

        $stmt = $conn->prepare("UPDATE users SET role=? WHERE user_id=?");
        $stmt->bind_param("si", $newRole, $id);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit();
}

if (isset($_POST['delete_user'])) {
    $id = (int)$_POST['user_id'];

    if ($id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #eef1f6;
    margin: 20px;
}

h2 {
    margin-bottom: 15px;
}

.back {
    padding: 6px 12px;
    background: #6a5acd;
    color: white;
    text-decoration: none;
    border-radius: 4px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

th {
    background: #6a5acd;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f2f2ff;
}


.switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 22px;
}
.switch input {
    display: none;
}
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #d9534f;
    border-radius: 22px;
    transition: .4s;
}
.slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 2px;
    bottom: 2px;
    background: white;
    border-radius: 50%;
    transition: .4s;
}
input:checked + .slider {
    background: #5cb85c;
}
input:checked + .slider:before {
    transform: translateX(24px);
}

.deleteBtn {
    background: #dc3545;
    border: none;
    padding: 5px 8px;
    border-radius: 4px;
    color: white;
    cursor: pointer;
}
</style>
</head>

<body>

<h2>Manage Users</h2>
<a class="back" href="admin_dashboard.php">← Back to Dashboard</a>
<br><br>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Toggle Role</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM users");
while($u = $result->fetch_assoc()) {
?>
<tr>
    <td><?= $u['user_id']; ?></td>
    <td><?= $u['name']; ?></td>
    <td><?= $u['email']; ?></td>
    <td><?= ucfirst($u['role']); ?></td>
    <td>
        <?php if ($u['user_id'] !== $_SESSION['user_id']) { ?>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="user_id" value="<?= $u['user_id']; ?>">
           <?php if ($u['role'] === 'admin') { ?>
  
    <label class="switch">
        <input type="checkbox" name="toggle_role" onchange="this.form.submit()" checked>
        <span class="slider"></span>
    </label>
<?php } else { ?>
 
    <label class="switch">
        <input type="checkbox" disabled>
        <span class="slider"></span>
    </label>
<?php } ?>

        </form>
        <?php } else { echo "You"; } ?>
    </td>
    <td>
        <?php if ($u['user_id'] !== $_SESSION['user_id']) { ?>
        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?')">
            <input type="hidden" name="user_id" value="<?= $u['user_id']; ?>">
            <button type="submit" name="delete_user" class="deleteBtn">Delete</button>
        </form>
        <?php } else { echo "—"; } ?>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>

