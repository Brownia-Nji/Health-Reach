<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Health Reach</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function leng(){
            var len=document.getElementById('new-password').value;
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
   
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: rgb(12, 203, 203);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="text-center">Reset Password</h2>
        <form action="" method="POST">
            <div class="form-group" >
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="new-password">New Password</label>
                <input type="password" class="form-control" id="new-password" name="new-password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm New Password</label>
                <input type="password" class="form-control" id="confirm-password" name="confirm-password" required>
            </div>
            <button type="submit" onclick="return  leng()" class="btn btn-primary btn-block" name="reset_password" style="background-color:rgb(12, 203, 203);">Reset Password</button>
        </form>
        <p class="link" style="text-align: center;">Go Back <a href="../authentication/login.php">Login</a></p>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
            $email = $_POST['email'];
            $newPassword = $_POST['new-password'];
            $confirmPassword = $_POST['confirm-password'];

            // Database connection
            $conn = new mysqli('localhost', 'root', '', 'registrationsystem');

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Check if email exists in the database
            $sql = "SELECT id FROM people WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                if ($newPassword === $confirmPassword) {
                    // Hash the new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update the password in the database
                    $updateSql = "UPDATE people SET password = ? WHERE email = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("ss", $hashedPassword, $email);

                    if ($updateStmt->execute()) {
                        echo "<div class='alert alert-success mt-3'>Password updated successfully!</div>";
                    } else {
                        echo "<div class='alert alert-danger mt-3'>Error updating password. Please try again later.</div>";
                    }

                    $updateStmt->close();
                } else {
                    echo "<div class='alert alert-danger mt-3'>Passwords do not match. Please try again.</div>";
                }
            } else {
                echo "<div class='alert alert-danger mt-3'>Email not found. Please check your email address.</div>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
