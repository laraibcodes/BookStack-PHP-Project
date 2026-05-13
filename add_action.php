<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
    // If not logged in, redirect to login with book info
    if(isset($_GET['id']) && isset($_GET['type'])){
        header("Location: login.php?book_id=" . $_GET['id'] . "&action=" . $_GET['type']);
    } else {
        header("Location: login.php");
    }
    exit();
}

if(isset($_GET['id']) && isset($_GET['type'])){
    $user_id = $_SESSION['user_id'];
    $book_id = $_GET['id'];
    $type = $_GET['type'];

    // Check if they already added it to prevent duplicates
    $check = mysqli_query($conn, "SELECT * FROM user_actions WHERE user_id='$user_id' AND book_id='$book_id' AND status='$type'");
    
    if(mysqli_num_rows($check) == 0){
        $sql = "INSERT INTO user_actions (user_id, book_id, status) VALUES ('$user_id', '$book_id', '$type')";
        if(!mysqli_query($conn, $sql)){
            die("Error inserting: " . mysqli_error($conn));
        }
    }
    
    // Redirect to appropriate page based on action type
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