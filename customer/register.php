l<?php
session_start();
include('../db.php'); 
$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fullname = trim($_POST['fullname']);
    $DateOfBirth = $_POST['DateOfBirth'];
    $gender = $_POST['gender'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if($password !== $confirm_password){
        $error = "Passwords do not match";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT customerId FROM customers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if($check->get_result()->num_rows > 0){
            $error = "Email already registered";
      } else {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO customers (fullname, DateOfBirth, gender, email, PhoneNumber, password) VALUES (?, ?, ? ,? ,? ,?)");
    $stmt->bind_param("ssssss", $fullname, $DateOfBirth, $gender, $email, $phone, $hashed_password);
    
    if($stmt->execute()){
        $success = "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $error = "Error: " . $stmt->error; // use $stmt->error to get better error
    }
}

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration - Event Ticketing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            background: linear-gradient(135deg, #ff6b6b 0%, #f06595 100%); /* Event pink/red theme */
            min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px;
        }
        .register-container {
            background: #fff; padding: 40px 35px; border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 480px;
        }
        .logo { text-align: center; margin-bottom: 25px; }
        .logo h1 { color: #f06595; font-size: 28px; font-weight: 700; }
        .logo p { color: #777; font-size: 14px; }
        .form-row { display: flex; gap: 15px; }
        .form-group { margin-bottom: 18px; flex: 1; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select {
            width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0;
            border-radius: 10px; font-size: 15px; transition: 0.3s;
        }
        .form-group input:focus, .form-group select:focus { 
            border-color: #f06595; outline: none; 
            box-shadow: 0 0 0 3px rgba(240,101,149,0.1);
        }
        .btn-register {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #ff6b6b 0%, #f06595 100%);
            color: white; border: none; border-radius: 10px;
            font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px;
            transition: 0.3s;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(240,101,149,0.4); }
        .links { text-align: center; margin-top: 20px; font-size: 14px; }
        .links a { color: #f06595; text-decoration: none; font-weight: 600; }
        .error { background: #ffe6e6; color: #d63031; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 15px; }
        .success { background: #e6ffe6; color: #28a745; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">
            <h1>🎟️ Create Account</h1>
            <p>Join Event Ticketing today</p>
        </div>
        
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <?php if($success) echo "<div class='success'>$success</div>"; ?>

        <form method="POST">
            <!-- 1. FullName -->
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" placeholder="Lance Odo" required>
            </div>

            <!-- 2. Date of Birth + 3. Gender side by side -->
            <div class="form-row">
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="DateOfBirth" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <!-- 4. Email -->
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@email.com" required>
            </div>

            <!-- 5. Phone Number -->
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="07XXXXXX" required>
            </div>

            <!-- 6. Password + 7. Confirm Password side by side -->
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Re-enter password" required>
                </div>
            </div>

            <button type="submit" class="btn-register">Register</button>
        </form>

        <div class="links">
            <p>Already have an account? <a href="login.php">Login Here</a></p>
        </div>
    </div>
</body>
</html>
