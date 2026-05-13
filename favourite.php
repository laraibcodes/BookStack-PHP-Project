<?php include 'db.php'; 
// Safety check: Guests cannot see Favourites
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Favourites | Library</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',serif}
        body{width:100%;min-height:100vh;background:linear-gradient(135deg,#001a4d 0%,#003366 100%);color:#fff;padding:40px}
        header{max-width:1100px;margin:0 auto 50px;text-align:center}
        .back-btn{display:inline-block;margin-bottom:20px;color:#d4af37;text-decoration:none;border:1px solid #d4af37;padding:5px 15px;border-radius:20px}
        .fav-grid { max-width:1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 35px; }
        .fav-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1.5px solid #d4af37;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            position: relative;
            transition: 0.5s;
        }
        .heart-tag {
            position: absolute; top: -15px; right: 15px; background: #d4af37; color: #001a4d;
            width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        }
        .book-cover { width: 100%; height: 280px; background: rgba(255, 255, 255, 0.1); border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; font-size: 3rem; }
        .btn-read { background: #d4af37; color: #001a4d; border: none; padding: 12px; border-radius: 8px; width: 100%; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="back-btn">← BACK TO HOME</a>
        <h1 style="letter-spacing:8px;font-weight:300">HEARTED COLLECTION</h1>
    </header>
    <main class="fav-grid">
        <?php
        // Get all books in the user's favourites
        $query = "SELECT b.* FROM books b 
                  JOIN user_actions ua ON b.id = ua.book_id 
                  WHERE ua.user_id = '" . $_SESSION['user_id'] . "' 
                  AND ua.status = 'favourite'";
        $result = mysqli_query($conn, $query);
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="fav-card">
                    <div class="heart-tag">♥</div>
                    <div class="book-cover">📕</div>
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p style="margin-bottom:15px; color:rgba(255,255,255,0.5)"><?php echo htmlspecialchars($row['author']); ?></p>
                    <div style="display:flex; gap:10px; flex-direction:column;">
                        <a href="read_book.php?id=<?php echo $row['id']; ?>" class="btn-read" style="text-decoration:none; display:block; text-align:center;">Read Now</a>
                        <a href="remove_action.php?id=<?php echo $row['id']; ?>&type=favourite" class="btn-read" style="text-decoration:none; background:#ff6b6b; border:none; cursor:pointer;">Remove from Favourites</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align:center; color:#ccc; padding:40px;'>💝 Your favourites list is empty. Go to Explore and heart your favorite books!</p>";
        }
        ?>
    </main>
</body>
</html>