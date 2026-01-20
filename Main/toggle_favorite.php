<?php
session_start();
include '../Connection/connection.php';


// Get product code from the request
$music_id = $_POST['music_id'];

// Check if the product is already in favorites
$get_favorite = $conn->prepare('SELECT * FROM favorite WHERE music_id = ? AND username = ?');
$get_favorite->bind_param('ss', $music_id , $_SESSION['username']);
$get_favorite->execute();
$result = $get_favorite->get_result();

if ($result->num_rows > 0) {
    // Product is already in favorites, so remove it
    $remove_favorite = $conn->prepare('DELETE FROM favorite WHERE music_id = ? AND username = ?');
    $remove_favorite->bind_param('ss', $music_id , $_SESSION['username']);
    if ($remove_favorite->execute()) {
        echo "Music removed from favorites!";
    } else {
        echo "error";
    }
} else {
    // Product is not in favorites, so add it
    $add_favorite = $conn->prepare('INSERT INTO favorite (music_id, username) VALUES (?, ?)');
    $add_favorite->bind_param('ss', $music_id , $_SESSION['username']);
    if ($add_favorite->execute()) {
        echo "Music added to favorites!";
    } else {
        echo "error";
    }
}
