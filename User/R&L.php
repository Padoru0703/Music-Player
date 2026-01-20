<?php
include '../Connection/connection.php';

    session_start();
    // Check if the form was submitted for registration
    if (isset($_POST['Register'])) {
        // Get user input for registration
        $username = $_POST['username'];
        $password = $_POST['password'];
        $confirm_password = $_POST['con_password'];
        $email = $_POST['email'];

        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match');</script>";
            echo "<script>window.location.href = '../User/login.php';</script>";
            exit(); // Stop further execution
        }

        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the user into the database
        $sql_insert_user = "INSERT INTO user (username, password,email) VALUES ('$username', '$hashed_password','$email')";

        if ($conn->query($sql_insert_user) === TRUE) {
            echo "<script>";
            echo "alert('Registration successful');";
            echo "window.location.href = '../User/login.php';"; // Redirect to registration form
            echo "</script>";
        } 
        
    }


    // Check if the form was submitted for login
    if (isset($_POST['Login'])) {
        // Get user input for login
        $username = $_POST['username'];
        $password = $_POST['password'];
    
        // Retrieve the user from the database
        $sql_get_user = "SELECT * FROM user WHERE username='$username'";
        $result = $conn->query($sql_get_user);
    
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['username'] = $username;
                    echo "<script>";
                    echo "alert('Login successful');";
                    echo "window.location.href = '../Main/main.php';"; // Redirect to main page
                    echo "</script>";
                }
             else {
                echo "<script>";
                echo "alert('Invalid Password');";
                echo "window.location.href = 'login.php';"; // Redirect to login form
                echo "</script>";
            }
        } else {
            echo "<script>";
            echo "alert('User Not Found');";
            echo "window.location.href = 'login.php';"; // Redirect to login form
            echo "</script>";
        }  

$conn->close();}
?>
