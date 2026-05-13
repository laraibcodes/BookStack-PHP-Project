<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personal Library | Home</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',serif}
        body{width:100%;height:100vh;background:linear-gradient(135deg,#001a4d 0%,#003366 100%);display:flex;justify-content:center;align-items:center;overflow:hidden;position:relative}
        .bubbles{position:absolute;width:100%;height:100%;z-index:0;top:0;left:0}
        .bubble{position:absolute;bottom:-150px;background:rgba(255,192,203,0.15);border-radius:50%;animation:rise 15s infinite ease-in-out;backdrop-filter:blur(5px);border:0.5px solid rgba(255,255,255,0.3)}
        @keyframes rise{0%{bottom:-200px;transform:translateX(0)}50%{transform:translateX(100px)}100%{bottom:110vh;transform:translateX(-100px)}}
        .main-container{position:relative;z-index:10;width:90%;max-width:1100px;text-align:center}
        .welcome-text{color:#fff;font-size:2.2rem;margin-bottom:50px;text-transform:uppercase;letter-spacing:5px;font-weight:300}
        .card-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:40px}
        .card{background:rgba(255,255,255,0.08);backdrop-filter:blur(15px);border-radius:15px;padding:60px 20px;color:#fff;text-decoration:none;border:2px solid #d4af37;transition:0.5s;cursor:pointer;display:block}
        .card:hover{transform:translateY(-10px);background:rgba(255,255,255,0.15);box-shadow:0 0 20px rgba(212,175,55,0.3)}
        .card h3{font-size:1.5rem;margin-bottom:15px;letter-spacing:2px;color:#fce4ec}
        .card p{font-size:0.9rem;color:rgba(255,255,255,0.7);line-height:1.6}
        .auth-nav{position:absolute;top:20px;right:40px;z-index:20}
        .auth-nav a{color:#d4af37;text-decoration:none;margin-left:20px;font-size:0.9rem;border:1px solid #d4af37;padding:5px 15px;border-radius:20px}
    </style>
</head>
<body>
    <div class="auth-nav">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span style="color:#fff">Welcome, <?php echo $_SESSION['fname']; ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>
    <div class="bubbles"><div class="bubble" style="width:80px;height:80px;left:5%"></div><div class="bubble" style="width:150px;height:150px;left:25%;animation-delay:2s"></div></div>
    <main class="main-container">
        <h1 class="welcome-text">Personal Library</h1>
        <div class="card-grid">
            <a href="explore.php" class="card"><h3>EXPLORE</h3><p>Discover new genres and authors.</p></a>
            <a href="reading_list.php" class="card"><h3>YOUR LIST</h3><p>Save books you are currently reading.</p></a>
            <a href="favourite.php" class="card"><h3>FAVOURITE</h3><p>Your personalized collection picks.</p></a>
        </div>
    </main>
</body>
</html>