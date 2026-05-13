<?php 
include 'db.php'; 
$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES ('$fname', '$lname', '$email', '$pass')";
    if(mysqli_query($conn, $sql)){ 
        $success = "Account created successfully! Redirecting to login...";
        header("refresh:2;url=login.php");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Library</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',serif}
        body{width:100%;height:100vh;background:linear-gradient(135deg,#001a4d 0%,#003366 100%);display:flex;justify-content:center;align-items:center}
        .signup-card{background:rgba(255,255,255,0.08);backdrop-filter:blur(20px);border:2px solid #d4af37;border-radius:20px;padding:40px;width:100%;max-width:450px;text-align:center}
        .glass-input{width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);padding:12px;border-radius:10px;color:#fff;margin-bottom:20px}
        .btn{width:100%;background:#d4af37;color:#001a4d;border:none;padding:14px;border-radius:10px;font-weight:600;cursor:pointer}
    </style>
</head>
<body>
    <div class="signup-card">
        <h2 style="color:#fff; letter-spacing:3px; margin-bottom:20px">REGISTER</h2>
        <?php if($error): ?>
            <div style="background:#ff6b6b; color:#fff; padding:12px; border-radius:8px; margin-bottom:20px; text-align:left;">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div style="background:#51cf66; color:#fff; padding:12px; border-radius:8px; margin-bottom:20px; text-align:left;">
                <strong>Success!</strong> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="fname" class="glass-input" placeholder="First Name" required>
            <input type="text" name="lname" class="glass-input" placeholder="Last Name" required>
            <input type="email" name="email" class="glass-input" placeholder="Email" required>
            <input type="password" name="pass" class="glass-input" placeholder="Password" required>
            <button type="submit" class="btn">CREATE ACCOUNT</button>
        </form>
        <p style="margin-top:20px; color:#ccc">Already have an account? <a href="login.php" style="color:#d4af37">Login</a></p>
    </div>
</body>
</html>