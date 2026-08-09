<?php
session_start();
include '../db.php';

$error = '';

if(isset($_POST['login'])){
    $username = $_POST['username']; 
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM administrators WHERE Username = ? OR Email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if(!$admin){
        die("DB FOUND 0 USERS");
    }

    // TEMPORARY PLAIN TEXT CHECK
    if($password == $admin['Password']){
        $_SESSION['admin_id'] = $admin['AdminID'];
        $_SESSION['admin_name'] = $admin['Name'];
        header("Location: dashboard.php");
        exit;
    } else {
        die("PASSWORD MISMATCH. DB has: " . $admin['Password']);
    }
}
 
?>



<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
body{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);height:100vh;display:flex;justify-content:center;align-items:center}
.login-box{background:#fff;padding:30px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:350px}
.login-box h2{text-align:center;color:#ee5a6f;margin-bottom:20px}
input{width:100%;padding:12px;border:2px solid #e3e8ee;border-radius:10px;margin-bottom:15px}
.btn{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);color:#fff;border:none;padding:12px;border-radius:10px;width:100%;font-weight:600;cursor:pointer}
.error{color:#991b1b;background:#fee2e2;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center}
</style>
</head>
<body>
<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username or email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login" class="btn">Login</button>
    </form>
</div>
</body>
</html>
