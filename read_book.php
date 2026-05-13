<?php include 'db.php'; 

// Redirect to login if not logged in
if(!isset($_SESSION['user_id'])){
    if(isset($_GET['id'])){
        header("Location: login.php?book_id=" . $_GET['id'] . "&action=reading");
    } else {
        header("Location: login.php");
    }
    exit();
}

// Get the book ID from URL
if(!isset($_GET['id'])){
    header("Location: explore.php");
    exit();
}

$book_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch the book details
$query = "SELECT * FROM books WHERE id = '$book_id'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    header("Location: explore.php");
    exit();
}

$book = mysqli_fetch_assoc($result);

// Add to reading list if not already there
$check = mysqli_query($conn, "SELECT * FROM user_actions WHERE user_id='$user_id' AND book_id='$book_id' AND status='reading'");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "INSERT INTO user_actions (user_id, book_id, status) VALUES ('$user_id', '$book_id', 'reading')");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['title']); ?> | Reading</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Georgia', serif; }
        body { width: 100%; min-height: 100vh; background: #1a1a1a; color: #333; }
        .reader-container { max-width: 900px; margin: 0 auto; background: #fff; min-height: 100vh; display: flex; flex-direction: column; }
        .reader-header { 
            background: linear-gradient(135deg, #001a4d 0%, #003366 100%); 
            color: #fff; 
            padding: 20px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .header-left { display: flex; gap: 20px; align-items: center; }
        .back-btn { 
            color: #d4af37; 
            text-decoration: none; 
            border: 1px solid #d4af37; 
            padding: 8px 15px; 
            border-radius: 20px;
            transition: 0.3s;
        }
        .back-btn:hover { background: #d4af37; color: #001a4d; }
        .book-title h2 { font-size: 1.5rem; color: #fff; }
        .book-title p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
        .reader-actions { display: flex; gap: 10px; }
        .action-link { 
            color: #d4af37; 
            text-decoration: none; 
            border: 1px solid #d4af37; 
            padding: 8px 15px; 
            border-radius: 20px;
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .action-link:hover { background: #d4af37; color: #001a4d; }
        .reader-content { flex-grow: 1; padding: 60px 40px; }
        .book-content { 
            line-height: 1.8; 
            font-size: 1.1rem; 
            color: #333;
            text-align: justify;
        }
        .placeholder { 
            color: #999; 
            font-style: italic; 
            padding: 40px; 
            text-align: center; 
            background: #f5f5f5; 
            border-radius: 10px;
        }
        .reader-footer { 
            padding: 20px 40px; 
            background: #f0f0f0; 
            text-align: center; 
            font-size: 0.9rem; 
            color: #666;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="reader-container">
        <div class="reader-header">
            <div class="header-left">
                <a href="reading_list.php" class="back-btn">← Back to List</a>
                <div class="book-title">
                    <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                    <p>By <?php echo htmlspecialchars($book['author']); ?></p>
                </div>
            </div>
            <div class="reader-actions">
                <a href="add_action.php?id=<?php echo $book_id; ?>&type=favourite" class="action-link">♥ Add to Favourites</a>
                <a href="remove_action.php?id=<?php echo $book_id; ?>&type=reading" class="action-link" style="border-color: #ff6b6b; color: #ff6b6b;">Remove from List</a>
            </div>
        </div>
        
        <div class="reader-content">
            <div class="book-content">
                <?php if(!empty($book['content'])): ?>
                    <?php echo nl2br(htmlspecialchars($book['content'])); ?>
                <?php else: ?>
                    <div class="placeholder">
                        📖 Book content is not available yet. This is a placeholder for the book reading interface.<br><br>
                        <strong><?php echo htmlspecialchars($book['title']); ?></strong><br>
                        By <?php echo htmlspecialchars($book['author']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="reader-footer">
            <p>Currently reading • Enjoy your book!</p>
        </div>
    </div>
</body>
</html>
