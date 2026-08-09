<?php require_once 'db.php';
if (isset($_SESSION['customer_id'])){header('Location: customer/dashboard.php');exit;}
if (isset($_SESSION['admin_id'])){header('Location: admin/dashboard.php');exit;}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>E-Ticketing System</title>
<style>body{background:#e8f5e9;font-family:'Segoe UI',sans-serif;margin:0}.navbar{background:linear-gradient(90deg,#1976d2,#42a5f5);padding:18px 40px;display:flex;justify-content:space-between;color:#fff;font-weight:700}.navbar a{color:#fff;text-decoration:none;margin-left:20px}.container{max-width:900px;margin:50px auto}.card{background:#fff;padding:40px;border-radius:16px;border-top:5px solid #1976d2;box-shadow:0 8px 25px rgba(25,118,210,0.2);text-align:center}h1{color:#1976d2}.btn{background:#1976d2;color:#fff;padding:12px 24px;border-radius:10px;text-decoration:none;display:inline-block;margin:8px;font-weight:600}.btn:hover{background:#0d47a1}</style>
</head><body>
<nav class="navbar"><span>🎟️ E-Ticketing System</span><div><a href="login.php">Login</a><a href="register.php">Register</a></div></nav>
<div class="container"><div class="card">
<h1>Welcome to the E-Ticketing System</h1>
<p style="color:#555">Book tickets online, upload payment proof, and track booking status in real time.</p>
<a class="btn" href="register.php">Get Started 📋 Register</a><br><br>
<a class="btn" href="login.php">Login</a>
</div></div></body></html>
