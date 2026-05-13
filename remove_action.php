<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['type'])){
    $user_id = $_SESSION['user_id'];
    $book_id = $_GET['id'];
    $type = $_GET['type'];

    // Delete the book from user_actions
    $sql = "DELETE FROM user_actions WHERE user_id='$user_id' AND book_id='$book_id' AND status='$type'";
    
    if(!mysqli_query($conn, $sql)){
        die("Error removing: " . mysqli_error($conn));
    }
    
    // Redirect back to appropriate page based on type
    if($type === 'favourite'){
        header("Location: favourite.php");
    } elseif($type === 'reading'){
        header("Location: reading_list.php");
    } else {
        header("Location: explore.php");
    }
    exit();
}
?>
