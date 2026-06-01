<!DOCTYPE html>
<html>
<head>
    <title>Hospital Search Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
       *{
    padding: 0%;
    margin: 0%;
    font-family: sans-serif;
    box-sizing: border-box;
}

body{
    background-color: white;
    text-align: center;
    justify-content: center;
    image-rendering: auto;
    border-image: 50%;
}

.container {
    width: 80%;
    margin: 0 auto;
}

.navbar {
    position: fixed;
    width: 100%;
    top: 0;
    background: #fff;
    box-shadow: 0 0 20px 0 black;
    padding: 1rem 0;
    z-index: 10;
}

.navbar .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar .logo {
    font-size: 2rem;
    color: black;
}
#reach{
    position: relative;
    color: rgb(12, 203, 203) ;
}

.navbar .nav-links {
    list-style: none;
    display: flex;
}

.navbar .nav-links li {
    margin-left: 20px;
}

.navbar .nav-links a {
    text-decoration: none;
    color: rgb(12, 203, 203) ;
    font-size: 1.2rem;
}

.navbar .nav-links a:hover {
    color: #007bff;
}
.main-content{
    margin-top: 6em;
}
h1{
    font-size: 35px;
    text-align: center;
    color: rgb(12, 203, 203);
}

.map iframe{
    width: 50%
    height: 50vh;
}
.footer {
    background: rgb(13, 13, 82);
    color: #fff;
    padding: 1rem 0;
    text-align: center;
    padding-bottom: 
}

footer p {
    margin: 0;
}
    </style>
</head>
<>
    <!-- Navigation Bar -->
    <header>
        <nav class="navbar">
            <div class="container" id="des">
                <h1 class="logo">Health <span id="reach"> Reach </span> </h1>
                <ul class="nav-links">
                    <li><a href="dashboard.php">Home</a></li>
                    <li><a href="../appiontment/appiontment.html">Appointment</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <div class="main-content">
        <h1 class="hes">Find A Hospital Based On Your Criteria</h1>
        <div class="container">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="form-inline">
                <div class="form-group mb-2">
                    <label class="sr-only">Specification (illness)</label>
                    <input type="text" class="form-control" id="id" name="specification" placeholder="Specification">
                </div>
                <div class="form-group mx-sm-3 mb-2">
                    <label class="sr-only">Location</label>
                    <input type="text" class="form-control" id="product" name="location" placeholder="Location">
                </div>
                <div class="form-group mx-sm-3 mb-2">
                    <label class="sr-only">Hospitals Ratings</label>
                    <input type="number" class="form-control" id="ratings" name="ratings" placeholder="Hospitals Ratings">
                </div>
                <div class="form-group mx-sm-3 mb-2">
                    <label class="sr-only">Price Range</label>
                    <input type="number" class="form-control" id="amount" name="price" placeholder="Price Range">
                </div>
                <button type="submit" name="res" class="btn btn-primary mb-2">Search</button>
            </form>

            <div class="table-container">
                <?php
                // Enable error reporting for debugging
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                error_reporting(E_ALL);

                $con = mysqli_connect("localhost", "root", "", "registrationsystem");
                if (!$con) {
                    die("Connection error: " . mysqli_connect_error());
                }

                if ($_SERVER['REQUEST_METHOD'] == "POST") {
                    $specification = mysqli_real_escape_string($con, $_POST['specification']);
                    $location = mysqli_real_escape_string($con, $_POST['location']);
                    $ratings = mysqli_real_escape_string($con, $_POST['ratings']);
                    $price = mysqli_real_escape_string($con, $_POST['price']);
                    $conditions = [];

                    if ($specification) {
                        $conditions[] = "specification='$specification'";
                    }
                    if ($location) {
                        $conditions[] = "location LIKE '%$location%'";
                    }
                    if ($ratings) {
                        $conditions[] = "ratings='$ratings'";
                    }
                    if ($price) {
                        $conditions[] = "price='$price'";
                    }

                    if (count($conditions) > 0) {
                        $sql = "SELECT * FROM hospitallocator WHERE " . implode(' AND ', $conditions);
                        $result = mysqli_query($con, $sql);
                        if ($result === FALSE) {
                            die("Query Failed: " . mysqli_error($con));
                        }

                        $numrows = mysqli_num_rows($result);
                        if ($numrows > 0) {
                            echo '<table class="table table-bordered">';
                            echo '<thead class="thead-dark">';
                            echo '<tr><th>Hospital</th><th>Location</th><th>Price</th></tr>';
                            echo '</thead>';
                            echo '<tbody>';
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr><td>{$row['hospitalname']}</td><td>{$row['specificlocation']}</td><td>{$row['price']}</td></tr>";
                            }
                            echo '</tbody>';
                            echo '</table>';
                            echo '<p style="text-align:center; font-size:25px;color:blue;">Use The Map To Find Your Way</p>';
                            echo '<div class="map">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2359.6478382991825!2d10.159114!3d5.963025!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10804c1c07360001%3A0x8e6e8a5f5af4edb7!2sBuea%2C%20Cameroon!5e0!3m2!1sen!2sus!4v1638204462226!5m2!1sen!2sus"
                                    style="border:0; width:80%; height:50vh;" loading="lazy">
                                </iframe></div>';

                        } else {
                            echo '<div class="alert alert-warning" role="alert">No results found</div>';
                        }
                        } else {
                            echo '<div class="alert alert-warning" role="alert">Please enter search criteria</div>';
                        }
                    }
                
                mysqli_close($con);
                ?>
                </div>
            </div>
        </div> <br>
        
        <!-- Footer -->
        <section class="footer"> 
            <footer>
                <div class="container">
                    <p id="foot">&copy; 2024 Health Reach. All rights reserved.</p>
                </div>
            </footer>
        </section>   

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>