
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mybooks";

$conn = mysqli_connect($host, $user, $pass, $dbname);
session_start(); 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize sample books if table is empty (only runs once)
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM books");
$row = mysqli_fetch_assoc($check);

if($row['count'] == 0) {
    $sample_books = [
        ['To Kill a Mockingbird', 'Harper Lee', 'A gripping tale of racial injustice and childhood innocence in the American South.'],
        ['1984', 'George Orwell', 'A dystopian novel about a totalitarian regime and the struggle for freedom and truth.'],
        ['Pride and Prejudice', 'Jane Austen', 'A romantic novel of manners exploring love, marriage, and social class in England.'],
        ['The Great Gatsby', 'F. Scott Fitzgerald', 'A classic American novel set in the Jazz Age exploring wealth, love, and the American Dream.'],
        ['Jane Eyre', 'Charlotte Brontë', 'A Gothic romance following an orphaned governess seeking love and independence.'],
        ['The Hobbit', 'J.R.R. Tolkien', 'An epic fantasy adventure of a hobbit on a quest to recover stolen treasure.'],
        ['Wuthering Heights', 'Emily Brontë', 'A dark romance set on the Yorkshire moors with themes of passion and revenge.'],
        ['The Catcher in the Rye', 'J.D. Salinger', 'A coming-of-age novel following a teenage boy navigating New York City and growing up.'],
        ['Moby Dick', 'Herman Melville', 'An epic tale of Captain Ahab\'s obsessive quest to hunt the white whale.'],
        ['Frankenstein', 'Mary Shelley', 'A gothic science fiction novel about a scientist and his monstrous creation.']
    ];
    
    foreach($sample_books as $book) {
        mysqli_query($conn, "INSERT INTO books (title, author, description) VALUES ('{$book[0]}', '{$book[1]}', '{$book[2]}')");
    }
}
?>