<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospitals Patnership - Health Reach</title>
    <link rel="stylesheet" href="m.css">
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
       
</head>
<body>
    <!-- Navigation Bar -->
    <header>
        <nav class="navbar">
            <div class="container">
                <h1 class="logo">Health <span id="reach"> Reach </span> </h1>
                <ul class="nav-links">
                    <li><a href="../main.php">Home</a></li>
                    <li><a href="../about/about.html">About</a></li>
                    <li><a href="../contact/contacts.html">Contact</a></li>
                    <li><input class="search" type="search" placeholder="Enter to search a hospital"></input></li>
                    <li><button type="submit" name="submit">Search</button></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container-content">
        <h3 class="text-center my-4">Patnership Hospitals</h3>
        <h1> Various Hospital In Patnership With Us</h1>

        <!-- section for displaying the info from the db -->
        <section class="patnership-hospitals">
            <!-- php for db connection. -->
            <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "hospital_system";

                // Create db connection
                $conn = new mysqli($servername, $username, $password, $database);

                // Check db connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Fetch hospital data
                $sql = "SELECT * FROM hospital";
                $result = $conn->query($sql);
            ?>

            <!-- displayin' the hospitals from the database. -->
                <div class="container-images">
                    
                <!-- code for seaching a hospital from the database -->
                    <div class="row">
                    <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="hospital">';
                                echo '<div class="hospital-image">';
                                echo '<img src="../img/hospital images/' . $row['image'] . '" alt="' . $row['name'] . '">';
                                echo '</div>';
                                echo '<div class="hospital-info">';
                                echo '<h2>' . $row['name'] . '</h2>';
                                echo '<p>' . $row['address'] . '</p>';
                                echo '<p>Ratings: ' . $row['ratings'] . '</p>';
                                echo '<p>Website: <a href="' . $row['website'] . '" target="_blank">' . $row['website'] . '</a></p>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo 'No hospitals found.';
                        }
                        $conn->close();
                    ?>
                    </div>
                </div>

    </section>
       
    <!-- Footer -->
    <footer class="das">
        <p style="color:white; text-align: center;background-color: rgb(15, 14, 61);padding: 12px;">&copy; 2024 Health Reach. All rights reserved.</p>
    </footer>
</body>
</html>
