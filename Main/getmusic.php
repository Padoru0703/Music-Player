<?php
// Assuming you have already established a connection to your database
require 'Connection/connection.php';

// Query to retrieve the music file path and other information from the database
$query = "SELECT music_path FROM music "; // Adjust this query according to your database schema
$statement = $pdo->query($query);

// Check if the query was successful
if ($statement) {
    // Fetch the music file path



} else {
    // If the query fails, output an error message
    echo "Failed to fetch music data";
}


?>


