<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Health Reach</title>
    <link rel="stylesheet" href="register.css"/>
</head>
<body>
<?php
// Start a session at the beginning
session_start();
$username = "root";
$servername = "localhost";
$password = "";
$dbname = "registrationsystem";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the submitted form data
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM bb WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify the password
        if (password_verify($pass, $row['password'])) {
            // Set session variables if needed
            $_SESSION['username'] = $user;
            // Redirect to the dashboard
            header("Location:../admin/admin.php");
            exit; // Always use exit after a header redirect
        } 
        else {
            echo "Invalid credentials.";
            
         }
    } 
    else {
        echo "<div style='margin-top: -470px;background-color: white;border-radius: 5px; width: 380px;padding:10px;text-align:center;margin-right:-380px;color:red;'>
        <h3>Incorrect Username/password.</h3><br/>
        <p class='link'>Click here to <a href='adminlogin.php'>Login</a> again.</p>
        </div>";
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
        <form class="form" method="post" name="login">
            <h1 class="login-title">Login</h1>
                <label>Name</label>
                <input type="text" class="login-input" name="username" placeholder="Username" autofocus="true" autocomplete="off" required/>
                <label>Password</label>
                <input type="password" class="login-input" name="password" placeholder="Password" autocomplete="off" required/>
                <p class="link">Forgot password?<a href="forgotpass.php">Reset password</a></p>
                <br>
                <input type="submit" id="submit" value="Login" name="submit" class="login-button"/>
                <p class="link">Don't have an account?<a href="adminregis.php">Register Now</a></p>
        </form>

</body>
</html>
