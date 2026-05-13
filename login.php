<?php 
include 'db.php'; 

$error = "";

// 1. If user is already logged in, send them to the dashboard immediately
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['pass'];
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if($row = mysqli_fetch_assoc($result)){
        if(password_verify($pass, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fname'] = $row['first_name'];
            
            // If user was trying to add a book, redirect to add_action.php with the book info
            if(isset($_GET['book_id']) && isset($_GET['action'])){
                header("Location: add_action.php?id=" . $_GET['book_id'] . "&type=" . $_GET['action']);
            } else {
                header("Location: index.php");
            }
            exit(); 
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with this email. Please create an account first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BookStack</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
        body{
            width:100%;
            height:100vh;
            background: linear-gradient(135deg, #001a4d 0%, #003366 100%);
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .login-card{
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(20px);
            border:2px solid #d4af37;
            border-radius:20px;
            padding:50px 40px;
            width:90%;
            max-width:400px;
            text-align:center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        .glass-input{
            width:100%;
            background:rgba(255,255,255,0.1);
            border:1px solid rgba(255,255,255,0.2);
            padding:12px;
            border-radius:10px;
            color:#fff;
            margin-bottom:20px;
            outline:none;
        }
        .glass-input::placeholder{ color: rgba(255,255,255,0.5); }
        .btn{
            width:100%;
            background:#d4af37;
            color:#001a4d;
            border:none;
            padding:14px;
            border-radius:10px;
            font-weight:600;
            cursor:pointer;
            transition: 0.3s;
        }
        .btn:hover{ background: #f1c40f; transform: scale(1.02); }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="color:#fff; letter-spacing:3px; margin-bottom:20px">LOGIN</h2>
        <?php if($error): ?>
            <div style="background:#ff6b6b; color:#fff; padding:12px; border-radius:8px; margin-bottom:20px; text-align:left;">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
            <?php if(strpos($error, "create an account") !== false): ?>
                <a href="signup.php" style="display:inline-block; background:#d4af37; color:#001a4d; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:600; margin-bottom:20px;">Create Account Now</a>
                <p style="color:#ccc; margin-bottom:20px;">or</p>
            <?php endif; ?>
        <?php endif; ?>
        <form method="POST" action="login.php<?php if(isset($_GET['book_id']) && isset($_GET['action'])): ?>?book_id=<?php echo $_GET['book_id']; ?>&action=<?php echo $_GET['action']; ?><?php endif; ?>">
            <input type="email" name="email" class="glass-input" placeholder="Email" required>
            <input type="password" name="pass" class="glass-input" placeholder="Password" required>
            <button type="submit" class="btn">SIGN IN</button>
        </form>
        <p style="margin-top:20px; color:#ccc">New here? <a href="signup.php" style="color:#d4af37; text-decoration:none;">Create Account</a></p>
    </div>
</body>
</html>