<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Explore | Library</title>
    <style>
        /* Your existing styles remain the same */
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
        body{width:100%;min-height:100vh;background:linear-gradient(135deg,#001a4d 0%,#003366 100%);color:#fff;padding:40px}
        header{max-width:1100px;margin:0 auto 50px;text-align:center}
        .back-btn{display:inline-block;margin-bottom:20px;color:#d4af37;text-decoration:none;border:1px solid #d4af37;padding:5px 15px;border-radius:20px}
        .glass-input{background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);backdrop-filter:blur(10px);padding:15px 25px;border-radius:30px;width:80%;max-width:500px;color:#fff;outline:0}
        .book-grid{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:30px}
        .book-card{background:rgba(255,255,255,0.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,0.1);border-radius:15px;padding:15px;text-align:center;transition:0.4s}
        .book-card:hover{transform:translateY(-10px);border-color:#d4af37}
        .book-cover{width:100%;height:250px;background:rgba(255,255,255,0.1);border-radius:10px;margin-bottom:15px;display:flex;align-items:center;justify-content:center;font-size:3rem;color:rgba(255,255,255,0.3)}
        .read-btn{background:0;border:1px solid #d4af37;color:#d4af37;padding:8px 15px;border-radius:5px;cursor:pointer;width:100%;transition:0.3s;text-decoration:none;display:block;margin-top:10px;font-size:0.9rem}
        .read-btn:hover{background:#d4af37;color:#001a4d}
        .btn-group{display:flex;gap:8px;margin-top:12px;flex-direction:column}
        .btn-small{background:0;border:1px solid #d4af37;color:#d4af37;padding:8px 12px;border-radius:5px;cursor:pointer;transition:0.3s;font-size:0.85rem;width:50%;display:inline-block}
        .btn-small:hover{background:#d4af37;color:#001a4d}
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="back-btn">← BACK TO HOME</a>
        <h1 style="letter-spacing:5px;font-weight:300">EXPLORE LIBRARY</h1>
        <div style="margin-top:20px"><input type="text" class="glass-input" placeholder="Search..."></div>
    </header>

    <main class="book-grid">
        <?php
        $query = "SELECT * FROM books";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="book-card">
                    <div class="book-cover"><?php echo ['📕','📗','📘','📙','📔','📓','📒','📖','📕','📗'][$row['id'] % 10]; ?></div> 
                    <h3 class="book-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="author">By <?php echo htmlspecialchars($row['author']); ?></p>
                    
                    <div class="btn-group">
                        <!-- Read Now button -->
                        <a href="read_book.php?id=<?php echo $row['id']; ?>" class="read-btn">📖 Read Now</a>
                        
                        <div style="display:flex; gap:8px;">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <!-- Logged-in users can add to list and favourite -->
                                <a href="add_action.php?id=<?php echo $row['id']; ?>&type=reading" class="btn-small" style="text-decoration:none; text-align:center;">+ List</a>
                                <a href="add_action.php?id=<?php echo $row['id']; ?>&type=favourite" class="btn-small" style="text-decoration:none; text-align:center;">♥ Fav</a>
                            <?php else: ?>
                                <!-- Guests must login first -->
                                <a href="login.php?book_id=<?php echo $row['id']; ?>&action=reading" class="btn-small" style="text-decoration:none; text-align:center; width:48%;">+ List</a>
                                <a href="login.php?book_id=<?php echo $row['id']; ?>&action=favourite" class="btn-small" style="text-decoration:none; text-align:center; width:48%;">♥ Fav</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align:center;'>No books found.</p>";
        }
        ?>
    </main>
</body>
</html>