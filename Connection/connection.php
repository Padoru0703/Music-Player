<?php

$database_host = "localhost";
$username = "root";
$password = "";
$database_name = "prggroup";

$conn = mysqli_connect($database_host, $username, $password, $database_name) or die("Connection failed: " . mysqli_connect_error());

if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}

?>

