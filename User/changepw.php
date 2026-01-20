<!DOCTYPE html>
<html lang="en">

<?php
session_start();
require '../Connection/connection.php';

if (isset($_POST['submit_edit'])) {
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];
    $username = $_SESSION['username'];

    // Retrieve the existing hashed password from the database
    $stmt = $conn->prepare('SELECT password FROM user WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $storedPassword = $row['password'];

    // Verify the existing password with the stored hashed password
    if (password_verify($oldPassword, $storedPassword)) {
        // Check if the new password and confirm password match
        if ($newPassword === $confirmPassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Update the user's password in the database
            $Update_User_Password = $conn->prepare('UPDATE user SET password=? WHERE username=?');
            $Update_User_Password->bind_param('ss', $hashedPassword, $username);

            if ($Update_User_Password->execute()) {
                $_SESSION['showAlert'] = 'block';
                $_SESSION['alert_message'] = 'Password updated successfully.';
            } else {
                $_SESSION['showAlert'] = 'block';
                $_SESSION['alert_message'] = 'Failed to update password: ' . $conn->error;
            }

            $Update_User_Password->close();
        } else {
            $_SESSION['showAlert'] = 'block';
            $_SESSION['alert_message'] = 'New password and confirm password do not match.';
        }
    } else {
        $_SESSION['showAlert'] = 'block';
        $_SESSION['alert_message'] = 'Existing password is incorrect.';
    }

    $stmt->close();
}
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Style/changepw.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Change Password</title>
</head>

<body>
    <section id="header">
        <div>
            <ul id="navbar">
                <li><a class="mainpage" href="../Main/main.php">Home</a></li>
                <li><a class="active" href="#">Change Password</a></li>
            </ul>
        </div>
    </section>
    <main>
        <div class="content">
        <div class="user-info">
                    <?php
                    // Check if the username is set in the session
                    if (isset($_SESSION['username'])) {
                        echo '<img src="../Image/user.gif"  alt="user" />';
                        echo '<p>';
                        echo '<a class="user">' . $_SESSION['username'] . '</a>';
                        echo '</p>';
                    }
                    ?>
        </div>
            <form id="inputForm" class="form-container" method="post">
                <?php
                include '../Connection/connection.php';
                $username = $_SESSION['username'];
                // Query to retrieve the user's email address based on their username
                $sqlinfo_Get = $conn->prepare('SELECT password FROM user WHERE username = ?');
                $sqlinfo_Get->bind_param('s', $username);
                $sqlinfo_Get->execute();
                $result = $sqlinfo_Get->get_result();
                $row = $result->fetch_assoc();
                ?>

                <div class="form-group">
                    <label for="oldPassword" class="form-label">Existing Password</label>
                    <input class="form-control" id="oldPassword" name="oldPassword" type="password" required>
                </div>
                <div class="form-group">
                    <label for="newPassword" class="form-label">New Password</label>
                    <input class="form-control" id="newPassword" name="newPassword" type="password" required>
                </div>
                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input class="form-control" id="confirmPassword" name="confirmPassword" type="password" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="submit_edit" class="btn btn-primary">Save changes</button>
                    <input type="reset" class="btn btn-secondary" value="Cancel">
                </div>
            </form>
        </div>
    </main>
</body>


<script>
        <?php if (isset($_SESSION['showAlert']) && $_SESSION['showAlert'] === 'block') { ?>
            alert("<?php echo $_SESSION['alert_message']; ?>");
        <?php
            // Reset the showAlert session variable after displaying the alert
            unset($_SESSION['showAlert']);
        } ?>
    </script>

</html>