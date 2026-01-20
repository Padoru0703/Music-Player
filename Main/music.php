<?php
// Assuming you have already established a connection to your database
require '../Connection/connection.php';

// Query to retrieve the music file path and other information from the database
// SQL query to retrieve MP3 BLOB data
$sql = "SELECT * FROM music WHERE music_id = 'm001'"; // Assuming 'id' is the primary key

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch row
    $row = $result->fetch_assoc();

    // Retrieve MP3 BLOB data
    $audio_blob = $row['music'];

    $image_blob = $row['music_image'];

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Player</title>
    <link rel="stylesheet" href="1.css">
</head>
<body>



<section>
    <img src="data:audio/mpeg;base64,<?php echo base64_encode( $image_blob); ?>" alt="">
<audio controls>
    <source src="data:audio/mpeg;base64,<?php echo base64_encode($audio_blob); ?>" type="audio/mpeg">
    Your browser does not support the audio element.
</audio>

</section>

<script>

</script>

</body>
</html>
