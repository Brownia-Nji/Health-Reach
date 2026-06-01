<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Registration - Health Reach</title>
    <link rel="stylesheet" href="register.css"/>
    <script>
        function leng(){
            var len=document.getElementById('cpas').value;
            if(len.length>=8 && len.length<15)
             {
                return true;
             }
             else{
                document.getElementById('vert').innerHTML="Password Lenght Must Be Greaterthan 8";
                return false;
            }
        }
    </script>
</head>
<body>
    <script>
        function validate()
        {
            var password = document.getElementById('pass').value;
            var confirm_password = document.getElementById('cpas').value;

            if(password != confirm_password){
                document.getElementById('vert').innerHTML = "Passwords not matched please verify.";
                return false;
            }
            return true;
        }
    </script>
     <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "registrationsystem";
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = $_POST['username'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $email = $_POST['email'];
        $sql = "INSERT INTO bb (username, password, email) VALUES ('$user', '$pass', '$email')";
        if ($conn->query($sql) === TRUE) {
             
             echo "<div style='margin-top: -596px;background-color: white;border-radius: 5px; width: 380px;padding:10px;text-align:center;margin-right:-380px;color:green;'>
                     <h3>You are registered successfully.</h3><br/>
                      <p class='link'>Click here to <a href='adminlogin.php'>Login</a></p>
                      </div>";
    
        } else {
             echo "<div class='form'>
                      <h3>Required fields are missing.</h3><br/>
                      <p class='link'>Click here to <a href='adminregis.php'>registration</a> again.</p>
                      </div>";
        }
    }
    ?>
    <form class="form" action="" method="post" onsubmit=" return validate()">
        <h1 class="login-title">Registration</h1>
            <label> Name </label>
            <input type="text" class="login-input" name="username" placeholder="Username" autocomplete="off" required/>
            <label> Email </label>
            <input type="email" class="login-input" name="email" placeholder="Email Adress" autocomplete="off" required>
            <label> Password </label>
            <input type="password" class="login-input" id="pass" name="password" placeholder="Password" autocomplete="off" required>
            <label> Confirm Password </label>
            <input type="password" class="login-input" id="cpas" name="Confirm Password" placeholder="Confirm Password">
            <p id="vert" style="font-family:sans-serif;text-align:center;color:red"></p> <br>
            <input type="submit" id="submit" name="submit" onclick="return leng()" value="Register" class="login-button">
            <p class="link">Already have an account? <a href="adminlogin.php">Login here</a></p>
    </form>

</body>
</html>
