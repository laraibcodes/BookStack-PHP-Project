<?php include 'db.php'; 
// Redirect to login if they try to access this without an account
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Reading List | Personal Library</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',serif}
        body{width:100%;min-height:100vh;background:linear-gradient(135deg,#001a4d 0%,#003366 100%);color:#fff;padding:40px}
        header{max-width:1100px;margin:0 auto 50px;text-align:center}
        .back-btn{display:inline-block;margin-bottom:20px;color:#d4af37;text-decoration:none;font-size:0.9rem;border:1px solid #d4af37;padding:5px 15px;border-radius:20px;transition:0.3s}
        .back-btn:hover{background:#d4af37;color:#001a4d}
        .list-container {max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;}
        .reading-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 25px;
            transition: 0.4s;
        }
        .mini-cover { width: 80px; height: 110px; background: rgba(255, 255, 255, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
        .book-info { flex-grow: 1; }
        .progress-container { width: 100%; max-width: 400px; background: rgba(255, 255, 255, 0.1); height: 8px; border-radius: 10px; margin-top: 10px; overflow: hidden; }
        .progress-fill { height: 100%; background: #d4af37; box-shadow: 0 0 10px rgba(212, 175, 55, 0.5); }
        .action-btn { background: 0; border: 1px solid #d4af37; color: #d4af37; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .action-btn:hover { background: #d4af37; color: #001a4d; }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="back-btn">← BACK TO HOME</a>
        <h1 style="letter-spacing:5px;font-weight:300">CURRENTLY READING</h1>
    </header>
    <main class="list-container">
        <?php
        // Get all books in the user's reading list
        $query = "SELECT b.* FROM books b 
                  JOIN user_actions ua ON b.id = ua.book_id 
                  WHERE ua.user_id = '" . $_SESSION['user_id'] . "' 
                  AND ua.status = 'reading'";
        $result = mysqli_query($conn, $query);
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="reading-card">
                    <div class="mini-cover">📖</div>
                    <div class="book-info">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p>By <?php echo htmlspecialchars($row['author']); ?></p>
                        <div class="progress-container"><div class="progress-fill" style="width: 0%;"></div></div>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <a href="read_book.php?id=<?php echo $row['id']; ?>" class="action-btn" style="text-decoration:none;">Continue Reading</a>
                        <a href="remove_action.php?id=<?php echo $row['id']; ?>&type=reading" class="action-btn" style="text-decoration:none; background:#ff6b6b; border-color:#ff6b6b;">Remove</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center; color:#ccc; padding:40px;'>📖 Your reading list is empty. Go to Explore and start building your collection!</p>";
        }
        ?>
    </main>
</body>
</html>