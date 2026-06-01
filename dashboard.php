<?php
include("auth_session.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="das.css">
    <title>Dashboard - Health Reach</title>
    <style>
        /* Ensure that section has proper spacing and alignment */
.user_access {
    padding: 20px;
    text-align: center;
}

/* Heading styling */
.user_access h1 {
    font-size: 2rem;
    margin-bottom: 20px;
    color: #333;
}

/* Container styling for rows */
.users {
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 70vh;
}

/* Row styling for layout */
.offer-row {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
    gap: 20px;
}

/* Individual column styling */
.offer-col {
    flex: 1;
    max-width: 400px; /* Adjust based on your design */
    padding: 15px;
    border-radius: 8px;
    background-color: #f8f9fa;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Hover effect for zoom and shadow */
.offer-col:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

/* Styling for links within offer columns */
.offer-col a {
    text-decoration: none;
    color: #007bff;
    font-size: 1.2rem;
    display: block;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

    </style>
    <script>
        // JavaScript to show the rating pop-up after a few minutes
        function showRatingPopup() {
            var ratingPopup = document.getElementById('ratingPopup');
            ratingPopup.style.display = 'block';
        }

        function closeRatingPopup() {
            var ratingPopup = document.getElementById('ratingPopup');
            ratingPopup.style.display = 'none';
        }

        // Wait 5000ms before showing the pop-up
        setTimeout(showRatingPopup, 5 * 1000);

        // Function to handle star rating click
        function rateSystem(rating) {
            alert('Thank you for rating us ' + rating + ' stars!');
            closeRatingPopup();
        }
    </script>
</head>
<body>
    <!-- Start of nav bar  -->
    <section class="container">
        <nav>
            <div class="links">
                <ul>
                    <li><a href="../main.php"> Home </a></li>
                    <li><a href="hosfinder.php"> Hospital Finder </a></li>
                    <li><a href="../appiontment/appiontment.html"> Appointment</a></li>
                    <li style="float: right "><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
    </section>
    <!-- End of nav bar -->

    <?php
        if (!isset($_SESSION['username'])) {
            header("Location: login.php");
            exit();
        }

        $conn = new mysqli('localhost', 'root', '', 'registrationsystem');

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $username = $_SESSION['username'];
        $sql = "SELECT * FROM people WHERE username='$username'";
        $result = $conn->query($sql);
        $user = $result->fetch_assoc();
        $conn->close();
        
        // Set default profile picture URL
        $defaultProfilePic = 'https://www.w3schools.com/w3images/avatar2.png'; // Placeholder avatar image URL
        $profilePic = $user['profile_picture'] ? $user['profile_picture'] : $defaultProfilePic;
    ?>

    <section class="user_dashboard">
        <div class="container_profile">
            <div>
                <h2 class="user_greeting">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <div>
                    <img id="profile" src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile Picture">
                    
                    <form method="POST" action="upload.php" enctype="multipart/form-data">
                        <p>Change Profile</p><br>
                        <div class="file-input">
                            <input type="file" name="profile_picture" id="profile_picture">
                            <input type="submit" name="submit" value="Upload Image">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="contianer_welcome">
            <div class="text">
            <h3><?php echo htmlspecialchars($_SESSION['username']); ?> Welcome To HRI.</h3><br>
                <p>At HRI, we’re dedicated to ensuring you receive the best possible care. Our plateform is deigned to make finding
                the bright hospital easy and straightforward. With personalised recommendations based on your specific health needs, 
                detail hpspital profiles, and user friendly appointment scheduling, we strive yo make your healthcare journy as 
                smooth as possible. Explore our comprehensive resources, all we strive for is leading the world to medical execelence
                and we are here to support you every step of the way.  </p>
            </div>
        </div>
    </section>

    <section class="user_access">
        <h1>Our Offers</h1>
        <div class="users">
            <div class="offer-row">
                <div class="offer-col">
                    <span> </span>
                    <div><a href="../specialities/specialities.html">Specialities</a></div>
                </div>
                <div class="offer-col">
                    <div><a href="../appiontment/appiontment.html">Appointment</a></div>
                    <span>  </span>
                </div>
            </div>
            <div class="offer-row">
                <div class="offer-col">
                    <span> </span>
                    <div><a href="hosfinder.php">Hospital Finder</a></div>
                </div>
                <div class="offer-col">
                    <span>  </span>
                    <div><a href="#.html">Rate Us</a></div>
                </div>
            </div>
        </div>
    </section>

    <section class="footer">
        <footer>
            <div class="footer-bottom">
                <p>&copy; 2024 HRI All rights reserved.</p>
            </div>
        </footer>
    </section>
    <!-- Rating pop-up -->
    <div id="ratingPopup">
        <h2>Please rate our system</h2>
        <div class="stars">
            <span onclick="rateSystem(1)">&#9733;</span>
            <span onclick="rateSystem(2)">&#9733;</span>
            <span onclick="rateSystem(3)">&#9733;</span>
            <span onclick="rateSystem(4)">&#9733;</span>
            <span onclick="rateSystem(5)">&#9733;</span>
        </div>
        <button id="closePopup" onclick="closeRatingPopup()">Cancel</button>
    </div>
</body>
</html>
