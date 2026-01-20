<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register and Login Account</title>
    <link rel="stylesheet" href="../Style/login.css">
</head>



<body>
    <section id="header">
        <a href="main.php"><img src="../Image/logo.png" class="logo" alt="" height="85"></a>
        <div>
            <ul id="navbar">
                <li><a class="main" href="../Main/main.php">Home</a></li>
                <li><a class="active1" href='login.php'>Login</a></li>
            </ul>
        </div>
    </section>
    <div class="hero">
        <div class="form-box">
            <div class="button-box">
                <div id="btn"></div>
                <button type="button" class="toggle-btn" onclick="login()">Log In</button>
                <button type="button" class="toggle-btn" onclick="register()">Register</button>
            </div>
            <form id="login" class="input" action="R&L.php" method="post">
                <input type="text" class="input-field" name="username" placeholder="Username" required>
                <input type="password" class="input-field" name="password" placeholder="Password" required>
                <span class="forgotpass">Forgot Password</span>
                <input type="checkbox" class="check-box"><span>Remember Password</span>
                <button type="submit" name="Login" value="Login" class="submit-btn">Log In</button>
            </form>
            <form id="register" class="input" action="R&L.php" method="post">
                <input type="text" class="input-field" name="username" placeholder="Username" required>
                <input type="email" class="input-field" name="email" placeholder="Email Address" required>
                <input type="password" class="input-field" name="password" placeholder="Password" required>
                <input type="password" class="input-field" name="con_password" placeholder="Confirm Password" required>
                <input type="checkbox" class="check-box" required><span>I agree to the </span><span class="terms">terms
                    and condition</span>
                <button type="submit" class="submit-btn" name="Register" value="Register">Register</button>
            </form>
        </div>
    </div>



</body>



</html>


<script>

    //for switching login and register page
    var x = document.getElementById("login");
    var y = document.getElementById("register");
    var z = document.getElementById("btn");

    function register() {
        x.style.left = "-400px";
        y.style.left = "50px";
        z.style.left = "110px";
    }

    function login() {
        x.style.left = "50px";
        y.style.left = "450px";
        z.style.left = "0px";
    }

</script>