<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrieve Password - Health Reach</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
            position: relative;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            position: absolute;
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
        }
        h2 {
            color: rgb(12, 203, 203);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <?php
            $host = "localhost";
            $dbname = "registrationsystem";
            $username = "root";
            $password = "";

            $con = mysqli_connect($host, $username, $password, $dbname);
            $errorMessage = ""; // Initialize an empty error message

            if (!$con) {
                die("Connection error: " . mysqli_connect_errno());
            }

            // Check if form is submitted
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name']) && isset($_POST['password'])) {
                $name = mysqli_real_escape_string($con, $_POST['name']);
                $pass = mysqli_real_escape_string($con, $_POST['password']);

                $sql = "SELECT * FROM main WHERE username='$name' AND password='$pass'";
                $result = $con->query($sql);

                if ($result === false) {
                    echo "Error: " . mysqli_error($con);
                } else {
                    $num_rows = $result->num_rows;
                    if ($num_rows > 0) {
                        $_SESSION['username'] = $name; // Use the correct variable for the session
                        header("Location: admin.php");
                        exit;
                    } else {
                        $errorMessage = "Invalid credentials"; // Set the error message
                    }
                }
            }

            mysqli_close($con);
        ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="error-message"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <h2 class="text-center"> Admin Login</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">User Name</label>
                <input type="text" class="form-control" id="name" name="name" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="off" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="background-color:rgb(12, 203, 203);">Login</button>
        </form>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
